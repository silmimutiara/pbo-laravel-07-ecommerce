<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderNotification;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Demo Admin & User
        $admin = User::updateOrCreate(
            ['email' => 'admin@marketplace.test'],
            [
                'name' => 'Admin Marketplace',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'email_verified_at' => now(),
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@marketplace.test'],
            [
                'name' => 'Silmi Mutiara Nabila',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '082233445566',
                'email_verified_at' => now(),
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@marketplace.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '085611223344',
                'email_verified_at' => now(),
            ]
        );

        Cart::firstOrCreate(['user_id' => $user->id]);
        Cart::firstOrCreate(['user_id' => $budi->id]);

        // 2. Alamat Pengiriman Demo
        $userAddress = Address::updateOrCreate(
            ['user_id' => $user->id, 'label' => 'Rumah'],
            [
                'recipient_name' => 'Silmi Mutiara Nabila',
                'phone' => '082233445566',
                'province' => 'Lampung',
                'city' => 'Bandar Lampung',
                'postal_code' => '35141',
                'full_address' => 'Jl. Prof. Dr. Sumantri Brojonegoro No. 1, Rajabasa',
                'is_default' => true,
            ]
        );

        $budiAddress = Address::updateOrCreate(
            ['user_id' => $budi->id, 'label' => 'Kantor'],
            [
                'recipient_name' => 'Budi Santoso',
                'phone' => '085611223344',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'postal_code' => '12190',
                'full_address' => 'Jl. Jenderal Sudirman Kav. 52-53, Kebayoran Baru',
                'is_default' => true,
            ]
        );

        // 3. Kategori Produk
        $categoriesData = [
            [
                'name' => 'Elektronik & Gadget',
                'slug' => 'elektronik-gadget',
                'icon' => 'bi-cpu',
                'description' => 'Perangkat komputer, keyboard, mouse, dan aksesoris elektronik modern.',
            ],
            [
                'name' => 'Fashion & Aksesoris',
                'slug' => 'fashion-aksesoris',
                'icon' => 'bi-bag-heart',
                'description' => 'Tas laptop, perlengkapan harian, dan aksesoris bergaya minimalis.',
            ],
            [
                'name' => 'Buku & E-Book',
                'slug' => 'buku-ebook',
                'icon' => 'bi-book',
                'description' => 'Buku cetak pemrograman serta modul e-book digital siap unduh.',
            ],
            [
                'name' => 'Software & Lisensi',
                'slug' => 'software-lisensi',
                'icon' => 'bi-window-stack',
                'description' => 'Lisensi software resmi dan aplikasi produktivitas digital.',
            ],
            [
                'name' => 'Perlengkapan Kerja',
                'slug' => 'perlengkapan-kerja',
                'icon' => 'bi-lamp',
                'description' => 'Lampu meja, tumbler, dan perlengkapan ruang belajar maupun kerja.',
            ],
            [
                'name' => 'Template & Desain',
                'slug' => 'template-desain',
                'icon' => 'bi-palette',
                'description' => 'UI Kit, template presentasi, dan aset desain siap pakai.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        // 4. Produk Fisik & Digital (Smart Product Type System)
        $productsData = [
            [
                'category_id' => $categories['elektronik-gadget']->id,
                'name' => 'Mechanical Keyboard Wireless 75%',
                'slug' => 'mechanical-keyboard-wireless-75',
                'sku' => 'PHY-ELK-001',
                'product_type' => 'physical',
                'price' => 650000,
                'stock' => 24,
                'weight_grams' => 850,
                'digital_file_path' => null,
                'digital_file_name' => null,
                'description' => 'Keyboard mekanikal kompak 75% dengan koneksi tri-mode (Bluetooth, 2.4GHz, dan kabel USB-C), hot-swappable switch, serta lampu backlight putih elegan untuk produktivitas harian.',
                'seller_name' => 'Nusantara Tech Official',
                'seller_city' => 'Bandar Lampung',
                'seller_rating' => 4.95,
                'is_active' => true,
                'is_recommended' => true,
                'sold_count' => 42,
            ],
            [
                'category_id' => $categories['elektronik-gadget']->id,
                'name' => 'Mouse Ergonomic Bluetooth Pro',
                'slug' => 'mouse-ergonomic-bluetooth-pro',
                'sku' => 'PHY-ELK-002',
                'product_type' => 'physical',
                'price' => 285000,
                'stock' => 35,
                'weight_grams' => 220,
                'digital_file_path' => null,
                'digital_file_name' => null,
                'description' => 'Mouse nirkabel ergonomis dengan klik senyap (silent click), sensor presisi hingga 4000 DPI, dan baterai isi ulang yang tahan hingga 60 hari.',
                'seller_name' => 'Nusantara Tech Official',
                'seller_city' => 'Bandar Lampung',
                'seller_rating' => 4.90,
                'is_active' => true,
                'is_recommended' => true,
                'sold_count' => 68,
            ],
            [
                'category_id' => $categories['fashion-aksesoris']->id,
                'name' => 'Tas Laptop Anti Air 15.6 Inch',
                'slug' => 'tas-laptop-anti-air-15-6-inch',
                'sku' => 'PHY-FSH-003',
                'product_type' => 'physical',
                'price' => 245000,
                'stock' => 18,
                'weight_grams' => 650,
                'digital_file_path' => null,
                'digital_file_name' => null,
                'description' => 'Ransel laptop berbahan kanvas water-repellent dengan kompartemen busa tebal untuk laptop hingga 15.6 inci, cocok untuk kuliah dan kerja.',
                'seller_name' => 'Urban Carry Studio',
                'seller_city' => 'Bandung',
                'seller_rating' => 4.85,
                'is_active' => true,
                'is_recommended' => false,
                'sold_count' => 31,
            ],
            [
                'category_id' => $categories['perlengkapan-kerja']->id,
                'name' => 'Lampu Meja Belajar LED Minimalis',
                'slug' => 'lampu-meja-belajar-led-minimalis',
                'sku' => 'PHY-KRS-004',
                'product_type' => 'physical',
                'price' => 175000,
                'stock' => 40,
                'weight_grams' => 550,
                'digital_file_path' => null,
                'digital_file_name' => null,
                'description' => 'Lampu meja LED dengan 3 mode warna cahaya (warm, neutral, cool white) serta pengatur tingkat kecerahan sentuh yang ramah di mata.',
                'seller_name' => 'Ruang Karya Living',
                'seller_city' => 'Yogyakarta',
                'seller_rating' => 4.88,
                'is_active' => true,
                'is_recommended' => false,
                'sold_count' => 27,
            ],
            [
                'category_id' => $categories['perlengkapan-kerja']->id,
                'name' => 'Tumbler Stainless Steel Matte 750ml',
                'slug' => 'tumbler-stainless-steel-matte-750ml',
                'sku' => 'PHY-KRS-005',
                'product_type' => 'physical',
                'price' => 129000,
                'stock' => 50,
                'weight_grams' => 400,
                'digital_file_path' => null,
                'digital_file_name' => null,
                'description' => 'Botol minum insulated double-wall stainless steel 304 yang menjaga suhu dingin hingga 18 jam dan panas hingga 10 jam.',
                'seller_name' => 'Ruang Karya Living',
                'seller_city' => 'Yogyakarta',
                'seller_rating' => 4.92,
                'is_active' => true,
                'is_recommended' => false,
                'sold_count' => 54,
            ],
            [
                'category_id' => $categories['buku-ebook']->id,
                'name' => 'Buku Panduan Pemrograman PHP & Laravel Modern',
                'slug' => 'buku-panduan-php-laravel-modern',
                'sku' => 'PHY-BKU-006',
                'product_type' => 'physical',
                'price' => 145000,
                'stock' => 15,
                'weight_grams' => 480,
                'digital_file_path' => null,
                'digital_file_name' => null,
                'description' => 'Buku cetak lengkap 380 halaman membahas konsep PBO PHP 8, arsitektur MVC, Eloquent ORM, Service Layer, hingga pengujian aplikasi Laravel.',
                'seller_name' => 'Pustaka Kode Indonesia',
                'seller_city' => 'Jakarta Pusat',
                'seller_rating' => 4.96,
                'is_active' => true,
                'is_recommended' => true,
                'sold_count' => 19,
            ],
            [
                'category_id' => $categories['buku-ebook']->id,
                'name' => 'E-Book Mastering PBO & Laravel 12 (Digital)',
                'slug' => 'ebook-mastering-pbo-laravel-12',
                'sku' => 'DIG-BKU-007',
                'product_type' => 'digital',
                'price' => 79000,
                'stock' => 9999,
                'weight_grams' => 0,
                'digital_file_path' => 'digital_products/ebook-pbo-laravel.txt',
                'digital_file_name' => 'E-Book-Mastering-PBO-Laravel-12.txt',
                'description' => 'Produk digital instan tanpa ongkos kirim. Berisi panduan praktis 14 materi PBO (Class, Inheritance, Polymorphism, Interface, Trait, Exception) dan studi kasus Laravel.',
                'seller_name' => 'Pustaka Kode Digital',
                'seller_city' => 'Digital Delivery',
                'seller_rating' => 4.98,
                'is_active' => true,
                'is_recommended' => true,
                'sold_count' => 95,
            ],
            [
                'category_id' => $categories['template-desain']->id,
                'name' => 'UI Kit Marketplace Bootstrap 5 Premium',
                'slug' => 'ui-kit-marketplace-bootstrap-5',
                'sku' => 'DIG-DSN-008',
                'product_type' => 'digital',
                'price' => 120000,
                'stock' => 9999,
                'weight_grams' => 0,
                'digital_file_path' => 'digital_products/ui-kit-marketplace.txt',
                'digital_file_name' => 'UI-Kit-Marketplace-Bootstrap5.txt',
                'description' => 'Koleksi komponen antarmuka marketplace siap pakai berbasis Bootstrap 5 (navbar, card produk, filter, keranjang, checkout, dashboard admin). Langsung diunduh setelah bayar.',
                'seller_name' => 'PixelCraft Digital Lab',
                'seller_city' => 'Digital Delivery',
                'seller_rating' => 4.94,
                'is_active' => true,
                'is_recommended' => true,
                'sold_count' => 73,
            ],
            [
                'category_id' => $categories['software-lisensi']->id,
                'name' => 'Lisensi Aplikasi Kasir UMKM Desktop 1 Tahun',
                'slug' => 'lisensi-aplikasi-kasir-umkm-1-tahun',
                'sku' => 'DIG-SFT-009',
                'product_type' => 'digital',
                'price' => 199000,
                'stock' => 9999,
                'weight_grams' => 0,
                'digital_file_path' => 'digital_products/lisensi-kasir-umkm.txt',
                'digital_file_name' => 'Lisensi-Kasir-UMKM.txt',
                'description' => 'Kode lisensi resmi aplikasi kasir POS untuk UMKM selama 12 bulan. File aktivasi digital otomatis tersedia begitu pembayaran terkonfirmasi.',
                'seller_name' => 'Solusi Niaga Software',
                'seller_city' => 'Digital Delivery',
                'seller_rating' => 4.91,
                'is_active' => true,
                'is_recommended' => false,
                'sold_count' => 41,
            ],
            [
                'category_id' => $categories['template-desain']->id,
                'name' => 'Paket Template Presentasi Tugas Besar Kuliah',
                'slug' => 'paket-template-presentasi-tugas-besar',
                'sku' => 'DIG-DSN-010',
                'product_type' => 'digital',
                'price' => 49000,
                'stock' => 9999,
                'weight_grams' => 0,
                'digital_file_path' => 'digital_products/template-presentasi.txt',
                'digital_file_name' => 'Template-Presentasi-Tugas-Besar.txt',
                'description' => 'Paket 15 layout slide presentasi akademik dengan tema ungu-biru modern untuk sidang dan demonstrasi tugas besar pemrograman.',
                'seller_name' => 'PixelCraft Digital Lab',
                'seller_city' => 'Digital Delivery',
                'seller_rating' => 4.93,
                'is_active' => true,
                'is_recommended' => false,
                'sold_count' => 88,
            ],
        ];

        $products = [];
        foreach ($productsData as $item) {
            $products[$item['slug']] = Product::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        // 5. Contoh Pesanan, Pembayaran, Ulasan, & Notifikasi untuk Data Awal Dashboard
        $order1 = Order::updateOrCreate(
            ['order_number' => 'ORD-20261201-0001'],
            [
                'user_id' => $user->id,
                'address_id' => $userAddress->id,
                'has_physical_items' => true,
                'has_digital_items' => false,
                'shipping_recipient_name' => $userAddress->recipient_name,
                'shipping_phone' => $userAddress->phone,
                'shipping_address_text' => $userAddress->formattedAddress(),
                'subtotal' => 650000,
                'shipping_cost' => 15000,
                'total_amount' => 665000,
                'status' => 'completed',
                'shipping_status' => 'delivered',
                'tracking_number' => 'JNE-0712260001',
                'notes' => 'Tolong kemas dengan bubble wrap.',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(7),
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $order1->id, 'product_id' => $products['mechanical-keyboard-wireless-75']->id],
            [
                'product_name' => $products['mechanical-keyboard-wireless-75']->name,
                'product_type' => 'physical',
                'unit_price' => 650000,
                'quantity' => 1,
                'subtotal' => 650000,
                'shipping_cost' => 15000,
                'download_count' => 0,
            ]
        );

        Payment::updateOrCreate(
            ['order_id' => $order1->id],
            [
                'payment_code' => 'PAY-20261201-0001',
                'method' => 'bank_transfer',
                'status' => 'paid',
                'amount' => 665000,
                'simulation_note' => 'Simulasi pembayaran Transfer Bank BCA terverifikasi.',
                'paid_at' => now()->subDays(10),
            ]
        );

        Review::updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $products['mechanical-keyboard-wireless-75']->id,
                'order_id' => $order1->id,
            ],
            [
                'rating' => 5,
                'comment' => 'Keyboard sangat nyaman dipakai coding Laravel, koneksi bluetooth stabil dan pengiriman cepat!',
                'reviewed_at' => now()->subDays(6),
            ]
        );

        OrderNotification::updateOrCreate(
            ['order_id' => $order1->id, 'title' => 'Pesanan Selesai'],
            [
                'user_id' => $user->id,
                'message' => 'Pesanan ORD-20261201-0001 telah diterima dan diselesaikan. Terima kasih telah berbelanja!',
                'is_read' => true,
            ]
        );

        // Pesanan Digital Selesai (Budi)
        $order2 = Order::updateOrCreate(
            ['order_number' => 'ORD-20261205-0002'],
            [
                'user_id' => $budi->id,
                'address_id' => null,
                'has_physical_items' => false,
                'has_digital_items' => true,
                'shipping_recipient_name' => null,
                'shipping_phone' => null,
                'shipping_address_text' => null,
                'subtotal' => 199000,
                'shipping_cost' => 0,
                'total_amount' => 199000,
                'status' => 'completed',
                'shipping_status' => 'not_required',
                'tracking_number' => null,
                'notes' => null,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $order2->id, 'product_id' => $products['ebook-mastering-pbo-laravel-12']->id],
            [
                'product_name' => $products['ebook-mastering-pbo-laravel-12']->name,
                'product_type' => 'digital',
                'unit_price' => 79000,
                'quantity' => 1,
                'subtotal' => 79000,
                'shipping_cost' => 0,
                'download_count' => 1,
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $order2->id, 'product_id' => $products['ui-kit-marketplace-bootstrap-5']->id],
            [
                'product_name' => $products['ui-kit-marketplace-bootstrap-5']->name,
                'product_type' => 'digital',
                'unit_price' => 120000,
                'quantity' => 1,
                'subtotal' => 120000,
                'shipping_cost' => 0,
                'download_count' => 1,
            ]
        );

        Payment::updateOrCreate(
            ['order_id' => $order2->id],
            [
                'payment_code' => 'PAY-20261205-0002',
                'method' => 'e_wallet',
                'status' => 'paid',
                'amount' => 199000,
                'simulation_note' => 'Simulasi pembayaran E-Wallet terverifikasi instan.',
                'paid_at' => now()->subDays(5),
            ]
        );

        Review::updateOrCreate(
            [
                'user_id' => $budi->id,
                'product_id' => $products['ebook-mastering-pbo-laravel-12']->id,
                'order_id' => $order2->id,
            ],
            [
                'rating' => 5,
                'comment' => 'Penjelasan materi PBO dan implementasi Service Layer sangat mudah dipahami, file langsung bisa diunduh.',
                'reviewed_at' => now()->subDays(4),
            ]
        );

        // Pesanan Sedang Diproses (Budi - Fisik)
        $order3 = Order::updateOrCreate(
            ['order_number' => 'ORD-20261214-0003'],
            [
                'user_id' => $budi->id,
                'address_id' => $budiAddress->id,
                'has_physical_items' => true,
                'has_digital_items' => false,
                'shipping_recipient_name' => $budiAddress->recipient_name,
                'shipping_phone' => $budiAddress->phone,
                'shipping_address_text' => $budiAddress->formattedAddress(),
                'subtotal' => 285000,
                'shipping_cost' => 15000,
                'total_amount' => 300000,
                'status' => 'processing',
                'shipping_status' => 'packed',
                'tracking_number' => null,
                'notes' => 'Kirim pada jam kerja.',
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $order3->id, 'product_id' => $products['mouse-ergonomic-bluetooth-pro']->id],
            [
                'product_name' => $products['mouse-ergonomic-bluetooth-pro']->name,
                'product_type' => 'physical',
                'unit_price' => 285000,
                'quantity' => 1,
                'subtotal' => 285000,
                'shipping_cost' => 15000,
                'download_count' => 0,
            ]
        );

        Payment::updateOrCreate(
            ['order_id' => $order3->id],
            [
                'payment_code' => 'PAY-20261214-0003',
                'method' => 'bank_transfer',
                'status' => 'paid',
                'amount' => 300000,
                'simulation_note' => 'Simulasi pembayaran Transfer Bank Mandiri berhasil.',
                'paid_at' => now()->subDay(),
            ]
        );

        OrderNotification::updateOrCreate(
            ['order_id' => $order3->id, 'title' => 'Pesanan Sedang Dikemas'],
            [
                'user_id' => $budi->id,
                'message' => 'Pembayaran untuk pesanan ORD-20261214-0003 telah diterima dan paket sedang dikemas.',
                'is_read' => false,
            ]
        );
    }
}
