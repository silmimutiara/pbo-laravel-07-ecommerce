<?php

namespace Tests\Feature;

use App\Exceptions\CheckoutException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\PaymentException;
use App\Interfaces\CheckoutInterface;
use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PboCheckoutServiceTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleData(): array
    {
        $user = User::factory()->create(['role' => 'user']);

        $address = Address::create([
            'user_id' => $user->id,
            'label' => 'Rumah',
            'recipient_name' => $user->name,
            'phone' => '08123456789',
            'province' => 'Lampung',
            'city' => 'Bandar Lampung',
            'postal_code' => '35141',
            'full_address' => 'Jl. Contoh No. 7',
            'is_default' => true,
        ]);

        $category = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'is_active' => true,
        ]);

        $physicalProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Keyboard Fisik',
            'slug' => 'keyboard-fisik',
            'sku' => 'PHY-001',
            'product_type' => 'physical',
            'price' => 300000,
            'stock' => 5,
            'weight_grams' => 800,
            'description' => 'Produk fisik uji',
            'is_active' => true,
        ]);

        $digitalProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'E-Book Digital',
            'slug' => 'ebook-digital',
            'sku' => 'DIG-001',
            'product_type' => 'digital',
            'price' => 50000,
            'stock' => 9999,
            'weight_grams' => 0,
            'digital_file_path' => 'digital_products/ebook-pbo-laravel.txt',
            'digital_file_name' => 'ebook-pbo-laravel.txt',
            'description' => 'Produk digital uji',
            'is_active' => true,
        ]);

        $cart = Cart::create(['user_id' => $user->id]);

        return compact('user', 'address', 'category', 'physicalProduct', 'digitalProduct', 'cart');
    }

    public function test_checkout_service_calculates_and_processes_mixed_order(): void
    {
        $data = $this->createSampleData();
        CartItem::create(['cart_id' => $data['cart']->id, 'product_id' => $data['physicalProduct']->id, 'quantity' => 2]);
        CartItem::create(['cart_id' => $data['cart']->id, 'product_id' => $data['digitalProduct']->id, 'quantity' => 1]);

        /** @var CheckoutInterface $checkout */
        $checkout = app(CheckoutInterface::class);
        $summary = $checkout->calculateSummary($data['cart']);

        // Fisik: 2 * 300.000 = 600.000; berat 2 * 800g = 1.6kg -> 2kg * 15.000 = 30.000
        // Digital: 1 * 50.000 = 50.000; ongkir = 0
        $this->assertSame(650000.0, $summary['subtotal']);
        $this->assertSame(30000.0, $summary['shipping_cost']);
        $this->assertSame(680000.0, $summary['total_amount']);
        $this->assertTrue($summary['has_physical_items']);
        $this->assertTrue($summary['has_digital_items']);

        $order = $checkout->processCheckout($data['user'], [
            'address_id' => $data['address']->id,
            'payment_method' => 'bank_transfer',
            'pay_now' => true,
        ]);

        $this->assertSame('processing', $order->status);
        $this->assertSame('packed', $order->shipping_status);
        $this->assertSame('paid', $order->payment->status);
        $this->assertSame(3, $data['physicalProduct']->fresh()->stock);
        $this->assertSame(2, $data['physicalProduct']->fresh()->sold_count);
        $this->assertSame(0, $data['cart']->items()->count());
        $this->assertGreaterThan(0, $order->notifications()->count());
    }

    public function test_digital_only_checkout_needs_no_address_and_auto_completes_on_pay(): void
    {
        $data = $this->createSampleData();
        CartItem::create(['cart_id' => $data['cart']->id, 'product_id' => $data['digitalProduct']->id, 'quantity' => 1]);

        /** @var CheckoutInterface $checkout */
        $checkout = app(CheckoutInterface::class);

        $order = $checkout->processCheckout($data['user'], [
            'payment_method' => 'e_wallet',
            'pay_now' => true,
        ]);

        $this->assertFalse($order->has_physical_items);
        $this->assertTrue($order->has_digital_items);
        $this->assertSame('0.00', $order->shipping_cost);
        $this->assertSame('not_required', $order->shipping_status);
        $this->assertSame('completed', $order->status);
        $this->assertSame('paid', $order->payment->status);
    }

    public function test_insufficient_stock_throws_exception_and_rolls_back_transaction(): void
    {
        $data = $this->createSampleData();
        CartItem::create(['cart_id' => $data['cart']->id, 'product_id' => $data['physicalProduct']->id, 'quantity' => 99]);

        /** @var CheckoutInterface $checkout */
        $checkout = app(CheckoutInterface::class);

        $this->expectException(InsufficientStockException::class);

        try {
            $checkout->processCheckout($data['user'], [
                'address_id' => $data['address']->id,
                'payment_method' => 'bank_transfer',
            ]);
        } finally {
            $this->assertSame(0, Order::count());
            $this->assertSame(5, $data['physicalProduct']->fresh()->stock);
        }
    }

    public function test_physical_checkout_without_address_throws_checkout_exception(): void
    {
        $data = $this->createSampleData();
        CartItem::create(['cart_id' => $data['cart']->id, 'product_id' => $data['physicalProduct']->id, 'quantity' => 1]);

        /** @var CheckoutInterface $checkout */
        $checkout = app(CheckoutInterface::class);

        $this->expectException(CheckoutException::class);
        $checkout->processCheckout($data['user'], [
            'payment_method' => 'bank_transfer',
        ]);
    }

    public function test_cod_on_digital_only_order_throws_payment_exception_and_rolls_back(): void
    {
        $data = $this->createSampleData();
        CartItem::create(['cart_id' => $data['cart']->id, 'product_id' => $data['digitalProduct']->id, 'quantity' => 1]);

        /** @var CheckoutInterface $checkout */
        $checkout = app(CheckoutInterface::class);

        $this->expectException(PaymentException::class);

        try {
            $checkout->processCheckout($data['user'], [
                'payment_method' => 'cod',
            ]);
        } finally {
            $this->assertSame(0, Order::count());
        }
    }

    public function test_refund_restores_physical_stock(): void
    {
        $data = $this->createSampleData();
        CartItem::create(['cart_id' => $data['cart']->id, 'product_id' => $data['physicalProduct']->id, 'quantity' => 2]);

        /** @var CheckoutInterface $checkout */
        $checkout = app(CheckoutInterface::class);
        $order = $checkout->processCheckout($data['user'], [
            'address_id' => $data['address']->id,
            'payment_method' => 'bank_transfer',
            'pay_now' => true,
        ]);

        $this->assertSame(3, $data['physicalProduct']->fresh()->stock);

        $paymentService = app(PaymentService::class);
        $refunded = $paymentService->updatePaymentStatus($order->payment, 'refunded', 'Uji refund');

        $this->assertSame('refunded', $refunded->status);
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(5, $data['physicalProduct']->fresh()->stock);
    }
}
