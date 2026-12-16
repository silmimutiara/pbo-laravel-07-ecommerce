<?php

namespace Tests\Feature;

use App\Domain\Products\DigitalProduct;
use App\Domain\Products\PhysicalProduct;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_access_admin_management_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->get(route('admin.categories.index'))->assertStatus(403);
        $this->actingAs($user)->get(route('admin.products.index'))->assertStatus(403);
        $this->actingAs($user)->post(route('admin.categories.store'), ['name' => 'Hack'])->assertStatus(403);

        $this->actingAs($admin)->get(route('admin.categories.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.products.index'))->assertStatus(200);
    }

    public function test_admin_dashboard_displays_real_database_metrics_and_chart_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $buyer = User::factory()->create(['role' => 'user']);
        $category = Category::create(['name' => 'Gadget', 'slug' => 'gadget', 'is_active' => true]);
        Product::create([
            'category_id' => $category->id,
            'name' => 'Mouse Pro',
            'slug' => 'mouse-pro',
            'sku' => 'PHY-M1',
            'product_type' => 'physical',
            'price' => 250000,
            'stock' => 10,
            'weight_grams' => 200,
            'description' => 'Mouse',
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_number' => 'ORD-DASH-01',
            'user_id' => $buyer->id,
            'subtotal' => 250000,
            'shipping_cost' => 15000,
            'total_amount' => 265000,
            'status' => 'completed',
            'shipping_status' => 'delivered',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'payment_code' => 'PAY-DASH-01',
            'method' => 'bank_transfer',
            'status' => 'paid',
            'amount' => 265000,
            'paid_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Rp 265.000')
            ->assertSee('ORD-DASH-01')
            ->assertSee('Grafik Penjualan');
    }

    public function test_admin_category_crud_and_safe_delete_guard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Create
        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Aksesoris Laptop',
                'icon' => 'bi-laptop',
                'description' => 'Berbagai aksesoris laptop',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $category = Category::where('name', 'Aksesoris Laptop')->firstOrFail();

        // Update
        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Aksesoris PC & Laptop',
                'icon' => 'bi-pc-display',
                'description' => 'Diperbarui',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Aksesoris PC & Laptop']);

        // Safe delete guard: jika ada produk, kategori tidak boleh terhapus
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Stand Laptop',
            'slug' => 'stand-laptop',
            'sku' => 'PHY-STL-1',
            'product_type' => 'physical',
            'price' => 150000,
            'stock' => 5,
            'weight_grams' => 400,
            'description' => 'Stand alumunium',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Setelah produk dihapus, kategori dapat dihapus
        $product->delete();
        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_crud_physical_and_digital_products_with_uploads_and_safe_delete(): void
    {
        Storage::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Software', 'slug' => 'software', 'is_active' => true]);

        $imageFile = UploadedFile::fake()->image('keyboard.jpg', 400, 400);

        // 1. Create Physical Product
        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Keyboard Admin Test',
                'sku' => 'PHY-ADM-01',
                'product_type' => 'physical',
                'price' => 450000,
                'stock' => 12,
                'weight_grams' => 750,
                'image' => $imageFile,
                'description' => 'Keyboard uji CRUD admin',
                'seller_name' => 'Admin Store',
                'seller_city' => 'Bandar Lampung',
                'is_active' => '1',
                'is_recommended' => '1',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success');

        $physical = Product::where('sku', 'PHY-ADM-01')->firstOrFail();

        try {
            $this->assertNotNull($physical->image);
            $this->assertFileExists(public_path($physical->image));

            // Detail admin menggunakan PBO PhysicalProduct
            $this->actingAs($admin)
                ->get(route('admin.products.show', $physical))
                ->assertStatus(200)
                ->assertSee(PhysicalProduct::class);

            // 2. Create Digital Product
            $digitalFile = UploadedFile::fake()->create('modul-laravel.pdf', 200, 'application/pdf');
            $this->actingAs($admin)
                ->post(route('admin.products.store'), [
                    'category_id' => $category->id,
                    'name' => 'E-Book Admin Test',
                    'sku' => 'DIG-ADM-02',
                    'product_type' => 'digital',
                    'price' => 99000,
                    'digital_file' => $digitalFile,
                    'description' => 'Produk digital uji admin',
                    'seller_name' => 'Digital Lab',
                    'is_active' => '1',
                ])
                ->assertRedirect(route('admin.products.index'))
                ->assertSessionHas('success');

            $digital = Product::where('sku', 'DIG-ADM-02')->firstOrFail();
            $this->assertSame(0, $digital->weight_grams);
            $this->assertSame('modul-laravel.pdf', $digital->digital_file_name);
            Storage::assertExists($digital->digital_file_path);

            $this->actingAs($admin)
                ->get(route('admin.products.show', $digital))
                ->assertStatus(200)
                ->assertSee(DigitalProduct::class);

            // 3. Filter pencarian di admin
            $this->actingAs($admin)
                ->get(route('admin.products.index', ['product_type' => 'digital']))
                ->assertStatus(200)
                ->assertSee('E-Book Admin Test')
                ->assertDontSee('Keyboard Admin Test');

            // 4. Update produk fisik
            $this->actingAs($admin)
                ->put(route('admin.products.update', $physical), [
                    'category_id' => $category->id,
                    'name' => 'Keyboard Admin Updated',
                    'sku' => 'PHY-ADM-01',
                    'product_type' => 'physical',
                    'price' => 475000,
                    'stock' => 20,
                    'weight_grams' => 800,
                    'description' => 'Deskripsi baru',
                    'seller_name' => 'Admin Store',
                    'seller_city' => 'Jakarta',
                    'is_active' => '1',
                ])
                ->assertRedirect(route('admin.products.index'))
                ->assertSessionHas('success');

            $this->assertDatabaseHas('products', [
                'id' => $physical->id,
                'name' => 'Keyboard Admin Updated',
                'stock' => 20,
            ]);

            // 5. Safe delete guard jika produk sudah masuk transaksi
            $buyer = User::factory()->create(['role' => 'user']);
            $order = Order::create([
                'order_number' => 'ORD-LOCK-01',
                'user_id' => $buyer->id,
                'subtotal' => 475000,
                'shipping_cost' => 15000,
                'total_amount' => 490000,
                'status' => 'completed',
                'shipping_status' => 'delivered',
            ]);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $physical->id,
                'product_name' => $physical->name,
                'product_type' => 'physical',
                'unit_price' => 475000,
                'quantity' => 1,
                'subtotal' => 475000,
                'shipping_cost' => 15000,
            ]);

            $this->actingAs($admin)
                ->delete(route('admin.products.destroy', $physical))
                ->assertRedirect(route('admin.products.index'))
                ->assertSessionHas('error');

            $this->assertDatabaseHas('products', ['id' => $physical->id]);

            // Produk digital tanpa transaksi bisa dihapus bersih
            $this->actingAs($admin)
                ->delete(route('admin.products.destroy', $digital))
                ->assertRedirect(route('admin.products.index'))
                ->assertSessionHas('success');

            $this->assertDatabaseMissing('products', ['id' => $digital->id]);
        } finally {
            if ($physical->image && File::exists(public_path($physical->image))) {
                File::delete(public_path($physical->image));
            }
        }
    }
}
