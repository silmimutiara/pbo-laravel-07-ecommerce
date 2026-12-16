<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontAndCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function seedStorefrontData(): array
    {
        $catGadget = Category::create([
            'name' => 'Elektronik & Gadget',
            'slug' => 'elektronik-gadget',
            'icon' => 'bi-cpu',
            'is_active' => true,
        ]);

        $catEbook = Category::create([
            'name' => 'Buku & E-Book',
            'slug' => 'buku-ebook',
            'icon' => 'bi-book',
            'is_active' => true,
        ]);

        $physical = Product::create([
            'category_id' => $catGadget->id,
            'name' => 'Keyboard Wireless Pro',
            'slug' => 'keyboard-wireless-pro',
            'sku' => 'PHY-101',
            'product_type' => 'physical',
            'price' => 550000,
            'stock' => 5,
            'weight_grams' => 800,
            'description' => 'Keyboard wireless berkualitas tinggi.',
            'seller_name' => 'Tech Nusantara',
            'seller_city' => 'Bandar Lampung',
            'seller_rating' => 4.90,
            'is_active' => true,
            'is_recommended' => true,
            'sold_count' => 25,
        ]);

        $digital = Product::create([
            'category_id' => $catEbook->id,
            'name' => 'E-Book Laravel PBO',
            'slug' => 'ebook-laravel-pbo',
            'sku' => 'DIG-202',
            'product_type' => 'digital',
            'price' => 85000,
            'stock' => 9999,
            'weight_grams' => 0,
            'digital_file_path' => 'digital_products/ebook-pbo-laravel.txt',
            'digital_file_name' => 'Ebook-Laravel-PBO.txt',
            'description' => 'Panduan lengkap Laravel dan PBO.',
            'seller_name' => 'Pustaka Kode',
            'seller_city' => 'Digital Delivery',
            'seller_rating' => 4.95,
            'is_active' => true,
            'is_recommended' => true,
            'sold_count' => 60,
        ]);

        $inactive = Product::create([
            'category_id' => $catGadget->id,
            'name' => 'Produk Nonaktif',
            'slug' => 'produk-nonaktif',
            'sku' => 'PHY-999',
            'product_type' => 'physical',
            'price' => 100000,
            'stock' => 10,
            'weight_grams' => 500,
            'description' => 'Tidak tampil.',
            'is_active' => false,
        ]);

        $reviewer = User::factory()->create(['name' => 'Reviewer Test', 'role' => 'user']);
        $order = \App\Models\Order::create([
            'order_number' => 'ORD-TEST-001',
            'user_id' => $reviewer->id,
            'subtotal' => 550000,
            'shipping_cost' => 15000,
            'total_amount' => 565000,
            'status' => 'completed',
            'shipping_status' => 'delivered',
        ]);

        Review::create([
            'user_id' => $reviewer->id,
            'product_id' => $physical->id,
            'order_id' => $order->id,
            'rating' => 5,
            'comment' => 'Barang sangat bagus dan sesuai deskripsi!',
            'reviewed_at' => now(),
        ]);

        return compact('catGadget', 'catEbook', 'physical', 'digital', 'inactive', 'reviewer');
    }

    public function test_homepage_renders_database_categories_and_products(): void
    {
        $data = $this->seedStorefrontData();

        $response = $this->get(route('home'));

        $response->assertStatus(200)
            ->assertSee('Elektronik &amp; Gadget', false)
            ->assertSee($data['physical']->name)
            ->assertSee($data['digital']->name)
            ->assertDontSee($data['inactive']->name);
    }

    public function test_catalog_search_and_filters_work_accurately(): void
    {
        $data = $this->seedStorefrontData();

        // Filter kata kunci
        $this->get(route('products.index', ['q' => 'Laravel']))
            ->assertStatus(200)
            ->assertSee($data['digital']->name)
            ->assertDontSee($data['physical']->name);

        // Filter tipe digital
        $this->get(route('products.index', ['type' => 'digital']))
            ->assertStatus(200)
            ->assertSee($data['digital']->name)
            ->assertDontSee($data['physical']->name);

        // Filter kategori + rentang harga
        $this->get(route('products.index', [
            'category' => 'elektronik-gadget',
            'min_price' => 500000,
            'max_price' => 600000,
        ]))
            ->assertStatus(200)
            ->assertSee($data['physical']->name)
            ->assertDontSee($data['digital']->name);
    }

    public function test_product_detail_shows_seller_reviews_and_smart_product_type_info(): void
    {
        $data = $this->seedStorefrontData();

        $this->get(route('products.show', $data['physical']->slug))
            ->assertStatus(200)
            ->assertSee($data['physical']->name)
            ->assertSee('Tech Nusantara')
            ->assertSee('Barang sangat bagus dan sesuai deskripsi!')
            ->assertSee('Pengiriman Kurir (Produk Fisik)');

        $this->get(route('products.show', $data['digital']->slug))
            ->assertStatus(200)
            ->assertSee($data['digital']->name)
            ->assertSee('Unduhan Instan (Produk Digital)')
            ->assertSee('Ebook-Laravel-PBO.txt');

        $this->get(route('products.show', $data['inactive']->slug))
            ->assertStatus(404);
    }

    public function test_user_can_add_product_to_cart_with_stock_validation(): void
    {
        $data = $this->seedStorefrontData();
        $buyer = User::factory()->create(['role' => 'user']);

        // Guest harus diarahkan ke login
        $this->post(route('cart.add'), [
            'product_id' => $data['physical']->id,
            'quantity' => 1,
        ])->assertRedirect(route('login'));

        // User berhasil tambah 2 unit ke keranjang
        $this->actingAs($buyer)
            ->from(route('products.show', $data['physical']->slug))
            ->post(route('cart.add'), [
                'product_id' => $data['physical']->id,
                'quantity' => 2,
            ])
            ->assertRedirect(route('products.show', $data['physical']->slug))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $data['physical']->id,
            'quantity' => 2,
        ]);

        // Tambah 4 lagi (total 6 > stok 5) harus ditolak dengan pesan error
        $this->actingAs($buyer)
            ->from(route('products.show', $data['physical']->slug))
            ->post(route('cart.add'), [
                'product_id' => $data['physical']->id,
                'quantity' => 4,
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $data['physical']->id,
            'quantity' => 2,
        ]);
    }
}
