<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

use App\Core\Database;

echo "Seeding Élite Business Multi-Universe database...\n";

// 1. RESET TABLES CLEANLY
Database::query("SET FOREIGN_KEY_CHECKS = 0");
$tablesToTruncate = [
    'role_permissions', 'roles', 'permissions', 'admins', 'users',
    'categories', 'brands', 'products', 'product_variants', 'product_images',
    'reviews', 'shipping_zones', 'coupons', 'settings',
    'order_items', 'payments', 'orders', 'debt_payments', 'debts'
];
foreach ($tablesToTruncate as $tbl) {
    try {
        Database::query("TRUNCATE TABLE `{$tbl}`");
    } catch (\Throwable) {
        // Ignore if table not yet created
    }
}
Database::query("SET FOREIGN_KEY_CHECKS = 1");

// Ensure debts tables exist
Database::query("
CREATE TABLE IF NOT EXISTS `debts` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `debt_number` VARCHAR(50) NOT NULL UNIQUE,
    `customer_name` VARCHAR(150) NOT NULL,
    `customer_phone` VARCHAR(50) NOT NULL,
    `customer_address` VARCHAR(255) NULL,
    `description` TEXT NOT NULL,
    `total_amount` DECIMAL(12, 2) NOT NULL,
    `paid_amount` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    `remaining_amount` DECIMAL(12, 2) NOT NULL,
    `due_date` DATE NULL,
    `status` ENUM('unpaid', 'partial', 'paid') NOT NULL DEFAULT 'unpaid',
    `notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_debt_status` (`status`),
    INDEX `idx_debt_due_date` (`due_date`),
    INDEX `idx_debt_customer` (`customer_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

Database::query("
CREATE TABLE IF NOT EXISTS `debt_payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `debt_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(12, 2) NOT NULL,
    `payment_method` VARCHAR(50) NOT NULL DEFAULT 'wave',
    `payment_date` DATE NOT NULL,
    `notes` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_dp_debt` FOREIGN KEY (`debt_id`) REFERENCES `debts` (`id`) ON DELETE CASCADE,
    INDEX `idx_dp_debt` (`debt_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");

// 2. ROLES & PERMISSIONS
$superAdminRoleId = Database::insert('roles', [
    'name' => 'Super Admin',
    'slug' => 'super-admin',
    'description' => 'Accès total à toute la plateforme Élite Business'
]);

$managerRoleId = Database::insert('roles', [
    'name' => 'Gestionnaire',
    'slug' => 'manager',
    'description' => 'Gestion des articles, stock, ventes, créances et clients'
]);

$perms = [
    ['name' => 'Voir le tableau de bord', 'slug' => 'dashboard.view', 'module' => 'Dashboard'],
    ['name' => 'Gérer les produits', 'slug' => 'products.manage', 'module' => 'Produits'],
    ['name' => 'Gérer les catégories', 'slug' => 'categories.manage', 'module' => 'Catégories'],
    ['name' => 'Gérer les commandes', 'slug' => 'orders.manage', 'module' => 'Commandes'],
    ['name' => 'Gérer les créances', 'slug' => 'debts.manage', 'module' => 'Finances'],
    ['name' => 'Gérer les clients', 'slug' => 'customers.manage', 'module' => 'Clients'],
    ['name' => 'Gérer les coupons', 'slug' => 'coupons.manage', 'module' => 'Promotions'],
    ['name' => 'Gérer les paramètres', 'slug' => 'settings.manage', 'module' => 'Configuration'],
];

foreach ($perms as $p) {
    $pid = Database::insert('permissions', $p);
    Database::insert('role_permissions', [
        'role_id' => $managerRoleId,
        'permission_id' => $pid
    ]);
}

// 3. ADMIN USERS
Database::insert('admins', [
    'role_id' => $superAdminRoleId,
    'firstname' => 'El Hadji',
    'lastname' => 'Boubacar',
    'email' => 'admin@elitebusiness.sn',
    'password' => password_hash('Admin@2026', PASSWORD_DEFAULT),
    'phone' => '+221 77 473 14 93',
    'is_active' => 1
]);

Database::insert('admins', [
    'role_id' => $superAdminRoleId,
    'firstname' => 'Boubacar',
    'lastname' => 'Mbaye',
    'email' => 'mbayeboubacar195@gmail.com',
    'password' => password_hash('Admin@2026', PASSWORD_DEFAULT),
    'phone' => '+221 77 473 14 93',
    'is_active' => 1
]);

// 4. CLIENT DE TEST
$testUserId = Database::insert('users', [
    'firstname' => 'Moussa',
    'lastname' => 'Diop',
    'email' => 'client@elitebusiness.sn',
    'phone' => '+221 77 473 14 93',
    'password' => password_hash('Client@2026', PASSWORD_DEFAULT),
    'status' => 'active',
    'email_verified_at' => date('Y-m-d H:i:s')
]);

// 5. MARQUES MULTI-UNIVERS
$brands = [
    ['name' => 'Élite Collection', 'slug' => 'elite-collection'],
    ['name' => 'Barista Home', 'slug' => 'barista-home'],
    ['name' => 'Apple', 'slug' => 'apple'],
    ['name' => 'Dell', 'slug' => 'dell'],
    ['name' => 'HP', 'slug' => 'hp'],
    ['name' => 'ASUS', 'slug' => 'asus'],
    ['name' => 'Logitech', 'slug' => 'logitech'],
    ['name' => 'Samsung', 'slug' => 'samsung'],
    ['name' => 'MSI', 'slug' => 'msi'],
];
$brandIds = [];
foreach ($brands as $b) {
    $brandIds[$b['slug']] = Database::insert('brands', $b);
}

// 6. CATÉGORIES MULTI-UNIVERS (BOUTIQUE GÉNÉRALISTE PREMIUM)
$categories = [
    [
        'name' => 'Mode & Sneakers',
        'slug' => 'mode-sneakers',
        'icon' => 'bag',
        'description' => 'Baskets tendance, sacs en cuir, streetwear et maroquinerie premium.'
    ],
    [
        'name' => 'Maison & Électroménager',
        'slug' => 'maison-electromenager',
        'icon' => 'home',
        'description' => 'Machines à café expresso, équipements cuisine et objets design.'
    ],
    [
        'name' => 'High-Tech & Smartphones',
        'slug' => 'high-tech-smartphones',
        'icon' => 'laptop',
        'description' => 'Ordinateurs portables, imprimantes Wi-Fi, stockage rapide et bureau.'
    ],
    [
        'name' => 'Montres & Accessoires',
        'slug' => 'montres-bijoux',
        'icon' => 'watch',
        'description' => 'Casques audio sans fil, claviers mécaniques, souris et accessoires.'
    ],
    [
        'name' => 'Gaming & Lifestyle',
        'slug' => 'gaming-lifestyle',
        'icon' => 'gamepad',
        'description' => 'Stations gaming, écrans incurvés 4K et équipements de divertissement.'
    ]
];
$catIds = [];
foreach ($categories as $i => $c) {
    $c['display_order'] = $i + 1;
    $catIds[$c['slug']] = Database::insert('categories', $c);
}

// 7. ARTICLES D'EXEMPLE MULTI-UNIVERS (PRIX RÉALISTES FCFA + RENDUS 3D)
$products = [
    [
        'category_slug' => 'mode-sneakers',
        'brand_slug' => 'elite-collection',
        'name' => 'Sneakers Élite Aero 3D — Cuir Blanc & Bleu Électrique',
        'slug' => 'sneakers-elite-aero-3d-bleu',
        'sku' => 'EB-SNK-AERO3D',
        'short_description' => 'Semelle ergonomique ultra-légère, cuir respirant haut de gamme, design urbain exclusif Élite Business.',
        'description' => "Affirmez votre style au quotidien avec les Sneakers Élite Aero 3D. Conçues en cuir souple blanc avec empiècements bleu royal, elles associent amorti nouvelle génération, finitions cousues main et maintien parfait pour la ville comme les sorties habillées.",
        'price' => 65000.00,
        'sale_price' => 55000.00,
        'stock' => 24,
        'is_featured' => 1,
        'is_popular' => 1,
        'is_promo' => 1,
        'main_image' => 'products/sneakers-3d.png',
    ],
    [
        'category_slug' => 'maison-electromenager',
        'brand_slug' => 'barista-home',
        'name' => 'Machine à Café Expresso Barista Pro 20 Bars — Inox & Noir Mat',
        'slug' => 'machine-cafe-expresso-barista-pro',
        'sku' => 'EB-HOME-CAFE20',
        'short_description' => 'Pression 20 bars, buse vapeur cappuccino/latte, chauffe rapide 30 secondes et panneau tactile LED bleu.',
        'description' => "Transformez votre cuisine ou votre bureau en véritable café italien. La Barista Pro 20 Bars extrait tous les arômes de votre café moulu ou dosettes avec une mousse onctueuse digne d'un professionnel.",
        'price' => 195000.00,
        'sale_price' => 175000.00,
        'stock' => 11,
        'is_featured' => 1,
        'is_popular' => 1,
        'is_promo' => 1,
        'main_image' => 'products/machine-cafe-3d.png',
    ],
    [
        'category_slug' => 'mode-sneakers',
        'brand_slug' => 'elite-collection',
        'name' => 'Sac à Dos Business & Voyage Cuir Premium — Noir & Bleu Royal',
        'slug' => 'sac-a-dos-business-cuir-bleu-royal',
        'sku' => 'EB-BAG-EXEC01',
        'short_description' => 'Cuir imperméable, compartiment PC 16" renforcé, port de charge USB intégré et dos ergonomique.',
        'description' => "Élégant et ultra-fonctionnel, le Sac à Dos Business Élite protège vos effets personnels, documents et ordinateur portable lors de tous vos déplacements professionnels ou voyages en avion.",
        'price' => 58000.00,
        'sale_price' => 49000.00,
        'stock' => 22,
        'is_featured' => 1,
        'is_popular' => 1,
        'is_promo' => 1,
        'main_image' => 'products/sac-dos-luxe-3d.png',
    ],
    [
        'category_slug' => 'high-tech-smartphones',
        'brand_slug' => 'apple',
        'name' => 'Apple MacBook Pro 14" M3 Pro — 18GB / 512GB SSD',
        'slug' => 'apple-macbook-pro-14-m3-pro',
        'sku' => 'EB-MBP14-M3',
        'short_description' => 'Puce Apple M3 Pro, écran Liquid Retina XDR 120Hz, 18 Go RAM unifiée, autonomie jusqu\'à 18h.',
        'description' => "Le MacBook Pro 14 pouces propulsé par la puce M3 Pro offre des performances exceptionnelles pour les entrepreneurs, créatifs et professionnels exigeants.",
        'price' => 1650000.00,
        'sale_price' => 1550000.00,
        'stock' => 8,
        'is_featured' => 1,
        'is_popular' => 1,
        'is_promo' => 1,
        'main_image' => 'products/laptop-premium.png',
    ],
    [
        'category_slug' => 'montres-bijoux',
        'brand_slug' => 'logitech',
        'name' => 'Casque Sans Fil Studio Élite Pro ANC — Réduction de Bruit',
        'slug' => 'casque-sans-fil-studio-elite-pro-anc',
        'sku' => 'EB-AUDIO-PRO',
        'short_description' => 'Réduction active du bruit hybride, autonomie 40h, son haute fidélité et coussinets mémoire de forme.',
        'description' => "Plongez dans votre musique ou passez vos appels professionnels en toute clarté grâce au casque sans fil Élite Pro ANC au confort exceptionnel.",
        'price' => 125000.00,
        'sale_price' => 98000.00,
        'stock' => 16,
        'is_featured' => 0,
        'is_popular' => 1,
        'is_promo' => 1,
        'main_image' => 'products/headset.png',
    ],
    [
        'category_slug' => 'high-tech-smartphones',
        'brand_slug' => 'msi',
        'name' => 'Kit Mémoire Corsair Vengeance RGB 32GB (2x16GB) DDR5',
        'slug' => 'corsair-vengeance-rgb-32gb-ddr5',
        'sku' => 'EB-RAM-DDR5-32',
        'short_description' => 'Fréquence 6000MHz, dissipateur aluminium anodisé noir, éclairage RGB dynamique 10 zones.',
        'description' => "Optimisez la réactivité de votre poste de travail ou PC gaming avec le kit Corsair Vengeance RGB DDR5 32GB. Performances extrêmes, stabilité professionnelle et design lumineux raffiné.",
        'price' => 115000.00,
        'sale_price' => 99000.00,
        'stock' => 14,
        'is_featured' => 0,
        'is_popular' => 0,
        'is_promo' => 1,
        'main_image' => 'products/ram-corsair-ddr5.png',
    ],
    [
        'category_slug' => 'gaming-lifestyle',
        'brand_slug' => 'asus',
        'name' => 'ASUS ROG Strix G16 — Core i9 / RTX 4070 / 32GB / 1TB SSD',
        'slug' => 'asus-rog-strix-g16-rtx4070',
        'sku' => 'EB-ROG-G16',
        'short_description' => 'Écran 240Hz Nebula, carte NVIDIA GeForce RTX 4070 8GB, refroidissement métal liquide.',
        'description' => "Puissance maximale pour le gaming, le montage vidéo 4K et l'architecture 3D dans un châssis portable au design affirmé.",
        'price' => 1350000.00,
        'sale_price' => 1250000.00,
        'stock' => 6,
        'is_featured' => 0,
        'is_popular' => 0,
        'is_promo' => 1,
        'main_image' => 'products/laptop-gaming.png',
    ],
    [
        'category_slug' => 'gaming-lifestyle',
        'brand_slug' => 'msi',
        'name' => 'Station Gaming Élite Alpha — Ryzen 7 / RTX 4080 Super / 32GB DDR5',
        'slug' => 'station-gaming-elite-alpha-rtx4080',
        'sku' => 'EB-DESK-ALPHA',
        'short_description' => 'Tour assemblée sur-mesure avec watercooling 360mm, verre trempé et éclairage ARGB bleu.',
        'description' => "Une machine d'exception pour le jeu en 4K Ultra, la création 3D et le streaming professionnel.",
        'price' => 2200000.00,
        'sale_price' => 2050000.00,
        'stock' => 4,
        'is_featured' => 0,
        'is_popular' => 1,
        'is_promo' => 0,
        'is_customizable' => 1,
        'main_image' => 'products/gaming-pc.png',
    ],
    [
        'category_slug' => 'gaming-lifestyle',
        'brand_slug' => 'samsung',
        'name' => 'Moniteur Studio 4K UltraSharp 32" HDR — USB-C',
        'slug' => 'moniteur-studio-4k-ultrasharp-32-hdr',
        'sku' => 'EB-MON-4K32',
        'short_description' => 'Dalle IPS 4K UHD bord à bord, 99% DCI-P3, pied aluminium brossé ergonomique et hub USB-C.',
        'description' => "Sublimez votre espace de travail et vos créations visuelles grâce à une précision colorimétrique digne d'un studio et un design ultra-fin sans bordure.",
        'price' => 420000.00,
        'sale_price' => 375000.00,
        'stock' => 6,
        'is_featured' => 0,
        'is_popular' => 0,
        'is_promo' => 1,
        'main_image' => 'products/monitor.png',
    ],
    [
        'category_slug' => 'montres-bijoux',
        'brand_slug' => 'logitech',
        'name' => 'Caméra Studio Logitech StreamCam Pro 4K — Autofocus HD',
        'slug' => 'logitech-streamcam-pro-4k',
        'sku' => 'EB-LOGI-CAM4K',
        'short_description' => 'Vidéo 4K Ultra HD 60fps, double microphone stéréo anti-bruit, correction lumineuse intelligente.',
        'description' => "Idéale pour vos visioconférences dirigeantes, réunions clients et créations de contenu avec une netteté studio instantanée.",
        'price' => 95000.00,
        'sale_price' => 82000.00,
        'stock' => 25,
        'is_featured' => 0,
        'is_popular' => 0,
        'is_promo' => 0,
        'main_image' => 'products/webcam.png',
    ],
    [
        'category_slug' => 'montres-bijoux',
        'brand_slug' => 'logitech',
        'name' => 'Clavier Mécanique Sans Fil Logitech MX Mechanical',
        'slug' => 'clavier-mecanique-logitech-mx-mechanical',
        'sku' => 'EB-LOGI-MXMECH',
        'short_description' => 'Switches tactiles silencieux, rétroéclairage intelligent, multi-appareils Bluetooth.',
        'description' => "Un clavier élégant en aluminium alliant frappe mécanique confortable et connectivité instantanée jusqu'à 3 appareils.",
        'price' => 110000.00,
        'sale_price' => 95000.00,
        'stock' => 18,
        'is_featured' => 0,
        'is_popular' => 0,
        'is_promo' => 1,
        'main_image' => 'products/keyboard.png',
    ],
    [
        'category_slug' => 'gaming-lifestyle',
        'brand_slug' => 'msi',
        'name' => 'Carte Graphique NVIDIA GeForce RTX 4080 Super 16GB',
        'slug' => 'nvidia-geforce-rtx-4080-super-16gb',
        'sku' => 'EB-GPU-4080S',
        'short_description' => 'Architecture Ada Lovelace, 16GB GDDR6X, DLSS 3.5, triple refroidissement silencieux ARGB.',
        'description' => "La référence absolue pour le rendu 3D professionnel, l'intelligence artificielle locale et le jeu en 4K Ultra sans compromis.",
        'price' => 890000.00,
        'sale_price' => 795000.00,
        'stock' => 10,
        'is_featured' => 0,
        'is_popular' => 0,
        'is_promo' => 1,
        'main_image' => 'products/gpu-rtx-4080super.png',
    ],
    [
        'category_slug' => 'high-tech-smartphones',
        'brand_slug' => 'samsung',
        'name' => 'Disque SSD NVMe Samsung 990 PRO 2TB avec Dissipateur',
        'slug' => 'samsung-990-pro-ssd-2tb-heatsink',
        'sku' => 'EB-SSD-990P-2T',
        'short_description' => 'Lecture jusqu\'à 7450 Mo/s, dissipateur aluminium intégré, compatible PC et PS5.',
        'description' => "Boostez votre espace et vos vitesses de chargement avec le SSD NVMe le plus performant du marché.",
        'price' => 175000.00,
        'sale_price' => 155000.00,
        'stock' => 20,
        'is_featured' => 0,
        'is_popular' => 1,
        'is_promo' => 0,
        'main_image' => 'products/ssd-samsung-990pro.png',
    ],
];

$productIds = [];
foreach ($products as $p) {
    $catSlug = $p['category_slug'];
    $catId = $catIds[$catSlug] ?? null;
    $brandId = $brandIds[$p['brand_slug']] ?? null;
    unset($p['category_slug'], $p['brand_slug']);
    $p['category_id'] = $catId;
    $p['brand_id'] = $brandId;
    $p['sales_count'] = rand(14, 92);
    $p['views_count'] = rand(180, 720);

    $pid = Database::insert('products', $p);
    $productIds[] = ['id' => $pid, 'name' => $p['name'], 'sku' => $p['sku'], 'price' => $p['sale_price'] ?? $p['price']];

    Database::insert('product_images', [
        'product_id' => $pid,
        'path' => $p['main_image'],
        'alt_text' => $p['name'],
        'display_order' => 1,
        'is_main' => 1
    ]);

    Database::insert('reviews', [
        'product_id' => $pid,
        'user_id' => $testUserId,
        'rating' => 5,
        'comment' => "Superbe article reçu sous 24h à Dakar ! Qualité conforme à la présentation 3D et service client très accueillant.",
        'is_approved' => 1
    ]);
}

// 8. ZONES DE LIVRAISON SÉNÉGAL
$zones = [
    ['name' => 'Dakar Centre & Plateau', 'description' => 'Livraison express en 24h à Dakar Centre', 'fee' => 2000.00, 'estimated_delivery' => '24 heures'],
    ['name' => 'Grand Dakar (Almadies, Yoff, Ouakam, Maristes)', 'description' => 'Livraison rapide zone métropolitaine', 'fee' => 2500.00, 'estimated_delivery' => '24-48 heures'],
    ['name' => 'Banlieue de Dakar (Keur Massar, Pikine, Guédiawaye, Rufisque)', 'description' => 'Livraison sécurisée banlieue dakaroise', 'fee' => 2500.00, 'estimated_delivery' => '24 heures'],
    ['name' => 'Régions (Thiès, Saint-Louis, Mbour, Kaolack, etc.)', 'description' => 'Expédition sécurisée par transporteur partenaire', 'fee' => 5000.00, 'estimated_delivery' => '48-72 heures']
];
$zoneIds = [];
foreach ($zones as $z) {
    $zoneIds[] = Database::insert('shipping_zones', $z);
}

// 9. COUPONS
Database::insert('coupons', [
    'code' => 'WELCOME10',
    'type' => 'percentage',
    'value' => 10.00,
    'min_order_amount' => 30000.00,
    'max_uses' => 500,
    'is_active' => 1,
    'starts_at' => date('Y-m-d H:i:s'),
    'expires_at' => date('Y-m-d H:i:s', strtotime('+1 year'))
]);

Database::insert('coupons', [
    'code' => 'ELITE2026',
    'type' => 'fixed',
    'value' => 15000.00,
    'min_order_amount' => 100000.00,
    'max_uses' => 100,
    'is_active' => 1,
    'starts_at' => date('Y-m-d H:i:s'),
    'expires_at' => date('Y-m-d H:i:s', strtotime('+1 year'))
]);

// 10. VENTES & COMMANDES DE DÉMONSTRATION (POUR ALIMENTER LES GRAPHIQUES DU DASHBOARD)
$sampleOrders = [
    ['num' => 'EB-VNT-2026-001', 'first' => 'Ibrahima', 'last' => 'Fall', 'phone' => '775123344', 'city' => 'Dakar', 'method' => 'wave', 'status' => 'delivered', 'pay' => 'paid', 'days_ago' => 0, 'prod_idx' => 0, 'qty' => 2],
    ['num' => 'EB-2026-WEB001', 'first' => 'Fatou', 'last' => 'Sall', 'phone' => '783441122', 'city' => 'Almadies', 'method' => 'wave', 'status' => 'confirmed', 'pay' => 'paid', 'days_ago' => 0, 'prod_idx' => 1, 'qty' => 1],
    ['num' => 'EB-VNT-2026-002', 'first' => 'Cheikh', 'last' => 'Ndiaye', 'phone' => '776554433', 'city' => 'Keur Massar', 'method' => 'cash', 'status' => 'delivered', 'pay' => 'paid', 'days_ago' => 1, 'prod_idx' => 2, 'qty' => 1],
    ['num' => 'EB-2026-WEB002', 'first' => 'Aminata', 'last' => 'Gueye', 'phone' => '764229900', 'city' => 'Plateau', 'method' => 'wave', 'status' => 'pending', 'pay' => 'paid', 'days_ago' => 2, 'prod_idx' => 3, 'qty' => 2],
    ['num' => 'EB-VNT-2026-003', 'first' => 'Ousmane', 'last' => 'Sy', 'phone' => '779887766', 'city' => 'Pikine', 'method' => 'wave', 'status' => 'delivered', 'pay' => 'paid', 'days_ago' => 3, 'prod_idx' => 5, 'qty' => 2],
    ['num' => 'EB-2026-WEB003', 'first' => 'Mariama', 'last' => 'Ba', 'phone' => '772110099', 'city' => 'Mermoz', 'method' => 'wave', 'status' => 'delivered', 'pay' => 'paid', 'days_ago' => 4, 'prod_idx' => 0, 'qty' => 3],
    ['num' => 'EB-VNT-2026-004', 'first' => 'Abdoulaye', 'last' => 'Diagne', 'phone' => '774332211', 'city' => 'Dakar', 'method' => 'cash', 'status' => 'delivered', 'pay' => 'paid', 'days_ago' => 5, 'prod_idx' => 1, 'qty' => 2],
    ['num' => 'EB-2026-WEB004', 'first' => 'Khadija', 'last' => 'Toure', 'phone' => '781992233', 'city' => 'Thiès', 'method' => 'wave', 'status' => 'delivered', 'pay' => 'paid', 'days_ago' => 35, 'prod_idx' => 6, 'qty' => 1],
    ['num' => 'EB-VNT-2026-005', 'first' => 'Modou', 'last' => 'Sarr', 'phone' => '775009988', 'city' => 'Dakar', 'method' => 'wave', 'status' => 'delivered', 'pay' => 'paid', 'days_ago' => 65, 'prod_idx' => 2, 'qty' => 2],
    ['num' => 'EB-2026-WEB005', 'first' => 'Awa', 'last' => 'Cisse', 'phone' => '778114455', 'city' => 'Yoff', 'method' => 'wave', 'status' => 'delivered', 'pay' => 'paid', 'days_ago' => 95, 'prod_idx' => 4, 'qty' => 1],
];

foreach ($sampleOrders as $so) {
    $prod = $productIds[$so['prod_idx']];
    $subtotal = (float) $prod['price'] * $so['qty'];
    $ship = str_starts_with($so['num'], 'EB-VNT-') ? 0.0 : 2500.0;
    $total = $subtotal + $ship;
    $createdAt = date('Y-m-d H:i:s', strtotime("-{$so['days_ago']} days"));

    $oid = Database::insert('orders', [
        'order_number' => $so['num'],
        'user_id' => $testUserId,
        'customer_firstname' => $so['first'],
        'customer_lastname' => $so['last'],
        'customer_email' => strtolower($so['first']) . '@client.sn',
        'customer_phone' => $so['phone'],
        'shipping_zone_id' => $zoneIds[0],
        'shipping_address' => $so['city'] . ', Dakar',
        'shipping_city' => $so['city'],
        'subtotal' => $subtotal,
        'shipping_cost' => $ship,
        'discount_amount' => 0.0,
        'total' => $total,
        'status' => $so['status'],
        'payment_method' => $so['method'],
        'payment_status' => $so['pay'],
        'created_at' => $createdAt,
        'updated_at' => $createdAt
    ]);

    Database::insert('order_items', [
        'order_id' => $oid,
        'product_id' => $prod['id'],
        'product_name' => $prod['name'],
        'product_sku' => $prod['sku'],
        'unit_price' => $prod['price'],
        'quantity' => $so['qty'],
        'total_price' => $subtotal
    ]);

    Database::insert('payments', [
        'order_id' => $oid,
        'transaction_id' => 'TXN-' . strtoupper(bin2hex(random_bytes(5))),
        'amount' => $total,
        'method' => $so['method'],
        'status' => $so['pay'],
        'created_at' => $createdAt
    ]);
}

// 11. CRÉANCES & DETTES D'EXEMPLE
$d1 = Database::insert('debts', [
    'debt_number' => 'CR-2026-0001',
    'customer_name' => 'Mamadou Ndiaye (Agence Digitale)',
    'customer_phone' => '775201488',
    'customer_address' => 'Point E, Dakar',
    'description' => 'Machine à Café Expresso Barista Pro + 2x Sacs Business Cuir Bleu Royal',
    'total_amount' => 273000.00,
    'paid_amount' => 150000.00,
    'remaining_amount' => 123000.00,
    'due_date' => date('Y-m-d', strtotime('+7 days')),
    'status' => 'partial',
    'notes' => 'Acompte de 150 000 FCFA versé par Wave. Solde prévu fin de semaine.'
]);
Database::insert('debt_payments', [
    'debt_id' => $d1,
    'amount' => 150000.00,
    'payment_method' => 'wave',
    'payment_date' => date('Y-m-d', strtotime('-3 days')),
    'notes' => 'Acompte initial Wave'
]);

$d2 = Database::insert('debts', [
    'debt_number' => 'CR-2026-0002',
    'customer_name' => 'Dr. Aïssatou Ba',
    'customer_phone' => '782345678',
    'customer_address' => 'Fann Résidence, Dakar',
    'description' => 'Pack Sneakers Élite Aero 3D + Sac Business + Casque ANC',
    'total_amount' => 225000.00,
    'paid_amount' => 0.00,
    'remaining_amount' => 225000.00,
    'due_date' => date('Y-m-d', strtotime('+12 days')),
    'status' => 'unpaid',
    'notes' => 'Règlement intégral prévu par Wave.'
]);

$d3 = Database::insert('debts', [
    'debt_number' => 'CR-2026-0003',
    'customer_name' => 'Saliou Mboup',
    'customer_phone' => '776112233',
    'customer_address' => 'Keur Massar, Dakar',
    'description' => 'Sneakers Élite Aero 3D + Clavier MX Mechanical',
    'total_amount' => 150000.00,
    'paid_amount' => 150000.00,
    'remaining_amount' => 0.00,
    'due_date' => date('Y-m-d', strtotime('-2 days')),
    'status' => 'paid',
    'notes' => 'Créance intégralement soldée par Wave.'
]);
Database::insert('debt_payments', [
    'debt_id' => $d3,
    'amount' => 150000.00,
    'payment_method' => 'wave',
    'payment_date' => date('Y-m-d', strtotime('-2 days')),
    'notes' => 'Règlement total Wave'
]);

// 12. PARAMÈTRES GÉNÉRAUX DU SITE
$settings = [
    'site_name' => 'ÉLITE BUSINESS',
    'site_tagline' => 'Boutique En Ligne Multi-Univers & Vitrine 3D à Dakar',
    'contact_email' => 'mbayeboubacar195@gmail.com',
    'contact_phone' => '+221 77 473 14 93',
    'contact_whatsapp' => '+221 77 473 14 93',
    'whatsapp_number' => '221774731493',
    'wave_payment_url' => 'https://pay.wave.com/m/M_sn_SJSi_uN37zrJ/c/sn/',
    'contact_address' => 'Keur Massar, Après Auchan cité Ucad 1, Dakar, Sénégal',
    'contact_hours' => 'Lundi - Samedi : 09h00 - 19h30',
    'free_shipping_threshold' => '250000',
    'currency' => 'FCFA',
    'facebook_url' => 'https://facebook.com/elitebusinesssn',
    'instagram_url' => 'https://instagram.com/elitebusinesssn',
    'linkedin_url' => 'https://linkedin.com/company/elitebusinesssn',
];
foreach ($settings as $k => $v) {
    Database::insert('settings', ['key' => $k, 'value' => $v]);
}

// 13. DESIGNS DE CUSTOMISATION
Database::query("
CREATE TABLE IF NOT EXISTS `custom_designs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(150) NOT NULL,
    `description` VARCHAR(255) NULL,
    `image` VARCHAR(255) NOT NULL,
    `price` DECIMAL(12, 2) NOT NULL DEFAULT 5000.00,
    `display_order` INT NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");
Database::query("TRUNCATE TABLE `custom_designs`");

$customDesigns = [
    ['title' => "Marbre Noir & Veines d'Or", 'description' => 'Finition luxe vinyle texturé ultra élégant', 'image' => 'custom/skin-marble-gold.jpg', 'price' => 5000, 'display_order' => 1, 'is_active' => 1],
    ['title' => 'Cyber Samurai Neo-Tokyo', 'description' => 'Illustration cyberpunk guerrier futuriste', 'image' => 'custom/skin-cyber-samurai.jpg', 'price' => 5000, 'display_order' => 2, 'is_active' => 1],
    ['title' => 'Anime Shonen Dragon Warrior', 'description' => 'Design manga dynamique haute résolution', 'image' => 'custom/skin-anime-manga.jpg', 'price' => 5000, 'display_order' => 3, 'is_active' => 1],
    ['title' => 'Carbone Forgé & Hexagone', 'description' => 'Look stealth motorsport noir et gris mat', 'image' => 'custom/skin-forged-carbon.jpg', 'price' => 5000, 'display_order' => 4, 'is_active' => 1],
    ['title' => "Ondes d'Or Kintsugi & Bleu Nuit", 'description' => 'Art japonais kintsugi vagues dorées', 'image' => 'custom/skin-gold-waves.jpg', 'price' => 5000, 'display_order' => 5, 'is_active' => 1],
];
foreach ($customDesigns as $cd) {
    Database::insert('custom_designs', $cd);
}

try {
    Database::query("ALTER TABLE `orders` MODIFY COLUMN `payment_method` ENUM('cod', 'wave', 'orange_money', 'card', 'cash') NOT NULL DEFAULT 'wave'");
} catch (\Throwable) {}

echo "Database seeded successfully with 6 multi-universe categories, 14 3D products, 10 demo sales/orders, and 3 client debts!\n";
