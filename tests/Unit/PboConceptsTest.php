<?php

namespace Tests\Unit;

use App\Domain\Products\DigitalProduct;
use App\Domain\Products\PhysicalProduct;
use App\Domain\Products\Product as DomainProduct;
use App\Exceptions\CheckoutException;
use App\Exceptions\InsufficientStockException;
use App\Helpers\CurrencyHelper;
use App\Interfaces\CheckoutInterface;
use App\Models\Product as EloquentProduct;
use App\Services\CheckoutService;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class PboConceptsTest extends TestCase
{
    public function test_product_domain_is_abstract_and_children_inherit_from_it(): void
    {
        $reflection = new ReflectionClass(DomainProduct::class);
        $this->assertTrue($reflection->isAbstract());

        $physicalModel = new EloquentProduct([
            'name' => 'Keyboard Mechanical',
            'product_type' => 'physical',
            'price' => 500000,
            'stock' => 10,
            'weight_grams' => 850,
            'is_active' => true,
        ]);
        $physicalModel->id = 1;

        $digitalModel = new EloquentProduct([
            'name' => 'E-Book Laravel',
            'product_type' => 'digital',
            'price' => 75000,
            'stock' => 9999,
            'weight_grams' => 0,
            'digital_file_path' => 'digital_products/ebook.txt',
            'digital_file_name' => 'ebook.txt',
            'is_active' => true,
        ]);
        $digitalModel->id = 2;

        $physical = DomainProduct::fromEloquent($physicalModel);
        $digital = DomainProduct::fromEloquent($digitalModel);

        $this->assertInstanceOf(PhysicalProduct::class, $physical);
        $this->assertInstanceOf(DomainProduct::class, $physical);
        $this->assertInstanceOf(DigitalProduct::class, $digital);
        $this->assertInstanceOf(DomainProduct::class, $digital);
    }

    public function test_polymorphism_between_physical_and_digital_products(): void
    {
        $physicalModel = new EloquentProduct([
            'name' => 'Monitor Stand',
            'product_type' => 'physical',
            'price' => 200000,
            'stock' => 5,
            'weight_grams' => 1500,
            'is_active' => true,
        ]);
        $physicalModel->id = 10;

        $digitalModel = new EloquentProduct([
            'name' => 'UI Kit Pro',
            'product_type' => 'digital',
            'price' => 200000,
            'stock' => 9999,
            'weight_grams' => 0,
            'digital_file_path' => 'digital_products/uikit.txt',
            'is_active' => true,
        ]);
        $digitalModel->id = 11;

        $physical = DomainProduct::fromEloquent($physicalModel);
        $digital = DomainProduct::fromEloquent($digitalModel);

        // Polymorphism: method sama, perilaku berbeda
        $this->assertTrue($physical->requiresShipping());
        $this->assertFalse($digital->requiresShipping());

        // 1500g * 1 = 1.5 kg -> dibulatkan ke atas 2 kg * Rp 15.000 = Rp 30.000
        $this->assertSame(30000.0, $physical->calculateShipping(1));
        $this->assertSame(230000.0, $physical->calculateTotal(1));

        $this->assertSame(0.0, $digital->calculateShipping(1));
        $this->assertSame(200000.0, $digital->calculateTotal(1));
    }

    public function test_encapsulation_constructor_destructor_and_exceptions(): void
    {
        $model = new EloquentProduct([
            'name' => 'Mouse Gaming',
            'product_type' => 'physical',
            'price' => 150000,
            'stock' => 2,
            'weight_grams' => 300,
            'is_active' => true,
        ]);
        $model->id = 20;

        $beforeDestructCount = DomainProduct::getDestructedInstancesCount();
        $product = new PhysicalProduct($model);

        $this->assertSame('Mouse Gaming', $product->getName());
        $this->assertSame(150000.0, $product->getPrice());
        $this->assertSame('Rp 150.000', $product->getFormattedPrice());

        // Encapsulation: menolak nilai negatif
        $caughtPriceException = false;
        try {
            $product->setPrice(-5000);
        } catch (CheckoutException) {
            $caughtPriceException = true;
        }
        $this->assertTrue($caughtPriceException);

        // Exception handling: stok tidak mencukupi
        $caughtStockException = false;
        try {
            $product->validatePurchase(5);
        } catch (InsufficientStockException $e) {
            $caughtStockException = true;
            $this->assertSame(2, $e->getAvailableStock());
            $this->assertSame(5, $e->getRequestedQuantity());
        }
        $this->assertTrue($caughtStockException);

        // Destructor dipanggil saat objek dihapus dari memori
        unset($product);
        $this->assertGreaterThan($beforeDestructCount, DomainProduct::getDestructedInstancesCount());
    }

    public function test_final_helper_static_method_and_interface_implementation(): void
    {
        $helperReflection = new ReflectionClass(CurrencyHelper::class);
        $this->assertTrue($helperReflection->isFinal());
        $this->assertSame('Rp 1.250.000', CurrencyHelper::formatRupiah(1250000));

        $serviceReflection = new ReflectionClass(CheckoutService::class);
        $this->assertTrue($serviceReflection->implementsInterface(CheckoutInterface::class));
    }
}
