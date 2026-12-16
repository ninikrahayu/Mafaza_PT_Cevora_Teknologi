<?php

return [
    'store' => [
        'name' => 'Mafaza',
        'tagline' => 'Pakaian & tas dengan palet hangat dan potongan yang tenang.',
        'description' => 'Katalog pakaian dan tas pilihan untuk gaya sehari-hari yang elegan, feminin, dan mudah dipadukan.',
        'whatsapp_number' => null,
        'email' => null,
        'address' => null,
        'operating_hours' => null,
        'instagram' => null,
        'tiktok' => null,
        'facebook' => null,
        'contact_note' => 'Informasi kontak toko akan diatur melalui CMS.',
    ],

    'hero' => [
        'eyebrow' => 'Pakaian & Tas · Koleksi Terkurasi',
        'title' => 'Gaya yang tenang, dipilih dengan teliti.',
        'description' => 'Mafaza menghadirkan pakaian dan tas dengan palet hangat, potongan yang nyaman, dan detail yang mudah dipadukan untuk hari-hari Anda.',
        'primary_cta' => 'Lihat Katalog',
        'secondary_cta' => 'Jelajahi Kategori',
        'image' => 'assets/images/hero-editorial.webp',
        'image_alt' => 'Model berambut pirang berdiri di area terbuka kota Tallinn dengan busana bernuansa netral.',
        'caption' => 'Potongan netral untuk dipadukan setiap hari.',
    ],

    'categories' => [
        ['name' => 'Atasan', 'slug' => 'atasan', 'caption' => 'Rajutan, kemeja, dan lapisan ringan.', 'image' => 'assets/images/beige-collared-knit.webp', 'alt' => 'Model mengenakan atasan rajutan kerah warna beige.'],
        ['name' => 'Bawahan', 'slug' => 'bawahan', 'caption' => 'Potongan nyaman untuk setiap hari.', 'image' => 'assets/images/cream-wide-leg-trousers.webp', 'alt' => 'Model mengenakan kamisol cream dan celana wide-leg.'],
        ['name' => 'Dress', 'slug' => 'dress', 'caption' => 'Siluet utuh yang mudah dipadukan.', 'image' => 'assets/images/ivory-sleeveless-dress.webp', 'alt' => 'Model mengenakan dress tanpa lengan warna ivory.'],
        ['name' => 'Outerwear', 'slug' => 'outerwear', 'caption' => 'Lapisan ringan untuk cuaca yang berubah.', 'image' => 'assets/images/soft-wool-coat.webp', 'alt' => 'Model mengenakan mantel panjang sambil memegang tas putih.'],
        ['name' => 'Setelan', 'slug' => 'setelan', 'caption' => 'Kombinasi serasi dalam satu langkah.', 'image' => 'assets/images/beige-knit-lounge-set.webp', 'alt' => 'Model mengenakan setelan rajutan warna beige.'],
        ['name' => 'Tas', 'slug' => 'tas', 'caption' => 'Pelengkap akhir dengan garis bersih.', 'image' => 'assets/images/ivory-leather-handbag.webp', 'alt' => 'Tas tangan kulit putih dengan kancing perak.'],
    ],

    'products' => [
        ['slug' => 'ivory-sleeveless-dress', 'name' => 'Ivory Sleeveless Dress', 'category' => 'Dress', 'category_slug' => 'dress', 'price' => 329000, 'image' => 'assets/images/ivory-sleeveless-dress.webp', 'alt' => 'Model mengenakan dress tanpa lengan warna ivory sambil memegang buket.', 'badge' => 'Koleksi Pilihan', 'colors' => ['Ivory', 'Soft Rose'], 'sizes' => ['XS', 'S', 'M', 'L'], 'short_description' => 'Dress tanpa lengan dengan siluet ringan dan garis yang bersih.', 'description' => 'Dress tanpa lengan berwarna ivory dengan potongan sederhana. Cocok dipadukan dengan outer ringan atau tas berstruktur untuk tampilan yang tenang.'],
        ['slug' => 'beige-collared-knit', 'name' => 'Beige Collared Knit', 'category' => 'Atasan', 'category_slug' => 'atasan', 'price' => 249000, 'image' => 'assets/images/beige-collared-knit.webp', 'alt' => 'Model mengenakan atasan rajutan kerah warna beige.', 'badge' => 'Koleksi Pilihan', 'colors' => ['Beige', 'Cream'], 'sizes' => ['S', 'M', 'L'], 'short_description' => 'Atasan rajutan berkerah dengan tekstur lembut dan nuansa netral.', 'description' => 'Atasan rajutan berkerah dalam warna beige. Potongan yang nyaman untuk dipadukan dengan celana netral atau rok bertekstur ringan.'],
        ['slug' => 'cream-wide-leg-trousers', 'name' => 'Cream Wide-Leg Trousers', 'category' => 'Bawahan', 'category_slug' => 'bawahan', 'price' => 279000, 'image' => 'assets/images/cream-wide-leg-trousers.webp', 'alt' => 'Model mengenakan kamisol cream dan celana wide-leg.', 'badge' => null, 'colors' => ['Cream', 'Taupe'], 'sizes' => ['S', 'M', 'L'], 'short_description' => 'Celana wide-leg dengan jatuh kain yang ringan dan nyaman.', 'description' => 'Celana wide-leg berwarna cream dengan siluet longgar. Mudah dipadukan dengan kamisol, kemeja, atau rajutan tipis.'],
        ['slug' => 'beige-knit-lounge-set', 'name' => 'Beige Knit Lounge Set', 'category' => 'Setelan', 'category_slug' => 'setelan', 'price' => 399000, 'image' => 'assets/images/beige-knit-lounge-set.webp', 'alt' => 'Model mengenakan setelan rajutan warna beige dengan lengan raglan.', 'badge' => null, 'colors' => ['Beige', 'Oat'], 'sizes' => ['S', 'M', 'L'], 'short_description' => 'Setelan rajutan serasi untuk tampilan santai yang rapi.', 'description' => 'Setelan rajutan warna beige dengan potongan santai. Dapat dikenakan bersama atau dipisah untuk beberapa gaya berbeda.'],
        ['slug' => 'ivory-leather-handbag', 'name' => 'Ivory Leather Handbag', 'category' => 'Tas', 'category_slug' => 'tas', 'price' => 459000, 'image' => 'assets/images/ivory-leather-handbag.webp', 'alt' => 'Tas tangan kulit putih dengan kancing perak.', 'badge' => 'Koleksi Pilihan', 'colors' => ['Ivory', 'Silver'], 'sizes' => [], 'short_description' => 'Tas tangan berstruktur dengan warna netral dan detail kancing perak.', 'description' => 'Tas tangan kulit berwarna ivory dengan kancing perak. Siluet bersih untuk melengkapi tampilan kasual maupun formal.'],
        ['slug' => 'soft-wool-coat', 'name' => 'Soft Wool Coat', 'category' => 'Outerwear', 'category_slug' => 'outerwear', 'price' => 529000, 'image' => 'assets/images/soft-wool-coat.webp', 'alt' => 'Model mengenakan mantel panjang sambil memegang tas putih.', 'badge' => 'Koleksi Pilihan', 'colors' => ['Taupe', 'Espresso'], 'sizes' => ['S', 'M', 'L'], 'short_description' => 'Mantel panjang dengan warna hangat dan potongan yang tenang.', 'description' => 'Mantel panjang berwarna netral untuk lapisan ekstra pada hari yang lebih sejuk. Padukan dengan tas putih untuk kontras lembut.'],
        ['slug' => 'cream-silk-pajama-set', 'name' => 'Cream Silk Pajama Set', 'category' => 'Setelan', 'category_slug' => 'setelan', 'price' => 359000, 'image' => 'assets/images/cream-silk-pajama-set.webp', 'alt' => 'Setelan piyama sutra cream dengan potongan longgar.', 'badge' => null, 'colors' => ['Cream'], 'sizes' => ['S', 'M', 'L'], 'short_description' => 'Setelan piyama sutra cream dengan nuansa lembut.', 'description' => 'Setelan piyama sutra berwarna cream untuk kenyamanan di rumah. Potongan longgar dengan detail sederhana.'],
        ['slug' => 'white-mini-bag', 'name' => 'White Mini Bag', 'category' => 'Tas', 'category_slug' => 'tas', 'price' => 299000, 'image' => 'assets/images/white-mini-bag.webp', 'alt' => 'Tas mini putih di atas bangku kayu.', 'badge' => null, 'colors' => ['White', 'Cream'], 'sizes' => [], 'short_description' => 'Tas mini putih untuk kebutuhan ringkas sehari-hari.', 'description' => 'Tas mini berwarna putih dengan bentuk ringkas. Cocok untuk membawa kebutuhan kecil saat beraktivitas.'],
        ['slug' => 'white-tailored-trousers', 'name' => 'White Tailored Trousers', 'category' => 'Bawahan', 'category_slug' => 'bawahan', 'price' => 259000, 'image' => 'assets/images/white-tailored-trousers.webp', 'alt' => 'Celana putih dengan potongan tailored.', 'badge' => null, 'colors' => ['White', 'Ivory'], 'sizes' => ['S', 'M', 'L'], 'short_description' => 'Celana putih berpotongan tailored untuk tampilan yang rapi.', 'description' => 'Celana putih dengan potongan tailored. Mudah dipadukan dengan atasan netral untuk gaya yang bersih dan terstruktur.'],
    ],

    'featured_product_slugs' => [
        'ivory-sleeveless-dress',
        'beige-collared-knit',
        'ivory-leather-handbag',
        'soft-wool-coat',
    ],

    'banner' => [
        'eyebrow' => 'Koleksi Editorial',
        'title' => 'Tas dengan garis yang tenang.',
        'description' => 'Lengkapi tampilan dengan tas berwarna netral yang mudah dipadukan bersama pakaian favorit Anda.',
        'cta' => 'Lihat Katalog',
        'image' => 'assets/images/banner-editorial-bag.webp',
        'alt' => 'Model berdiri di latar putih sambil memegang tas wanita warna beige.',
    ],

    'advantages' => [
        ['number' => '01', 'title' => 'Pakaian & tas terkurasi', 'description' => 'Katalog difokuskan pada pakaian dan tas yang mudah dipadukan dalam palet hangat.'],
        ['number' => '02', 'title' => 'Pemesanan via WhatsApp', 'description' => 'Setelah menemukan produk, lanjutkan pemesanan melalui percakapan WhatsApp.'],
        ['number' => '03', 'title' => 'Warna & ukuran', 'description' => 'Pakaian memiliki pilihan warna dan ukuran; tas tersedia dalam pilihan warna.'],
    ],
];
