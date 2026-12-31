<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Core\Csrf;
use App\Core\Database;
use App\Core\FileUpload;
use App\Core\ValidationException;
use App\Models\Cart;
use App\Models\Debt;
use App\Models\Order;
use App\Models\PasswordReset;
use App\Models\Product;
use App\Models\User;

echo "=== TESTS AUTOMATISÉS ELITE BUSINESS ===\n\n";

$passed = 0;
$total = 0;

function assertTest(string $description, bool $condition) {
    global $passed, $total;
    $total++;
    if ($condition) {
        $passed++;
        echo " [PASS] {$description}\n";
    } else {
        echo " [FAIL] {$description}\n";
    }
}

// 1. Database Connection
assertTest("Connexion MySQL via PDO active", Database::connection() instanceof PDO);

// 2. Catalog check
$productsCount = Product::count();
assertTest("Catalogue contient au moins 8 produits réels", $productsCount >= 8);

// 3. User verification
$testUser = User::verifyCredentials('client@elitebusiness.sn', 'Client@2026');
assertTest("Authentification d'un client de test valide", $testUser !== null && $testUser['email'] === 'client@elitebusiness.sn');

// 4. Cart flow
$cart = Cart::getOrCreate();
assertTest("Création ou récupération du panier actif", !empty($cart['id']));

$firstProduct = Product::all()[0];
Database::insert('cart_items', [
    'cart_id' => $cart['id'],
    'product_id' => $firstProduct['id'],
    'quantity' => 2,
    'price' => $firstProduct['sale_price'] ?? $firstProduct['price']
]);
$summary = Cart::getSummary((int) $cart['id']);
assertTest("Calcul du total panier avec 2 articles", $summary['count'] >= 2 && $summary['subtotal'] > 0);

// Clean test cart
Database::delete('cart_items', 'cart_id = :cid', ['cid' => $cart['id']]);

// 5. Order generation format
$orderNum = Order::generateOrderNumber();
assertTest("Format du numéro de commande EB-YYYY-XXXX", str_starts_with($orderNum, 'EB-' . date('Y') . '-'));

// 6. Password reset security policy (256-bit SHA-256 hashed token, single-use, validation)
$resetEmail = 'client@elitebusiness.sn';
$plainToken = PasswordReset::createToken($resetEmail);
$storedRow = Database::fetch('SELECT token FROM password_resets WHERE LOWER(email) = :em LIMIT 1', ['em' => $resetEmail]);
assertTest(
    "Jeton mot de passe oublié (64 hex) stocké haché en SHA-256",
    strlen($plainToken) === 64
        && $storedRow !== null
        && $storedRow['token'] !== $plainToken
        && hash_equals($storedRow['token'], hash('sha256', $plainToken))
);

assertTest(
    "Vérification du jeton valide et rejet d'un jeton falsifié",
    PasswordReset::verifyToken($resetEmail, $plainToken) === true
        && PasswordReset::verifyToken($resetEmail, str_repeat('a', 64)) === false
);

$consumedType = PasswordReset::consumeAndUpdatePassword($resetEmail, $plainToken, 'TempReset2026!');
$updatedWorks = User::verifyCredentials($resetEmail, 'TempReset2026!') !== null;
$reuseBlocked = PasswordReset::verifyToken($resetEmail, $plainToken) === false;
// Restaurer le mot de passe du client de test après validation
Database::update('users', ['password' => password_hash('Client@2026', PASSWORD_DEFAULT)], 'email = :em', ['em' => $resetEmail]);
assertTest(
    "Réinitialisation mot de passe réussie + invalidation usage unique",
    $consumedType === 'user' && $updatedWorks && $reuseBlocked
);

// 7. CSRF verification (valid vs forged)
$csrfToken = Csrf::token();
assertTest(
    "Protection CSRF valide le jeton légitime et rejette un jeton falsifié",
    Csrf::verify($csrfToken) === true && Csrf::verify(str_repeat('0', 64)) === false
);

// 8. Account & Wishlist views integrity
$accountViews = ['index.php', 'orders.php', 'order_detail.php', 'profile.php', 'wishlist.php'];
$allViewsExist = true;
foreach ($accountViews as $vf) {
    if (!is_file(BASE_PATH . '/app/Views/account/' . $vf)) {
        $allViewsExist = false;
    }
}
assertTest("Toutes les vues Espace Client et Favoris existent sur disque", $allViewsExist);

// 9. FileUpload rejects forged non-image upload
$uploadRejected = false;
try {
    FileUpload::storeImage(
        ['name' => 'shell.jpg', 'tmp_name' => __FILE__, 'error' => UPLOAD_ERR_OK, 'size' => 128],
        sys_get_temp_dir(),
        'uploads/test',
        'test'
    );
} catch (ValidationException) {
    $uploadRejected = true;
}
assertTest("FileUpload rejette un fichier PHP déguisé en image .jpg", $uploadRejected);

// 10. Debts stats & WhatsApp receipt URL
$debtStats = Debt::stats();
$sampleOrder = Database::fetch('SELECT id FROM orders ORDER BY id DESC LIMIT 1');
$receiptOk = false;
if ($sampleOrder) {
    $fullOrder = Order::findWithItems((int) $sampleOrder['id']);
    $waUrl = $fullOrder ? Order::whatsappReceiptUrl($fullOrder) : '';
    $receiptOk = str_starts_with($waUrl, 'https://wa.me/') && str_contains(urldecode($waUrl), 'Merci pour votre confiance');
}
assertTest("Module Créances (stats) et génération du reçu WhatsApp opérationnels", isset($debtStats['recovery_rate']) && $receiptOk);

// 11. 2-photo product gallery sync & removal
$galleryOk = false;
if (!empty($firstProduct['id'])) {
    $pid = (int) $firstProduct['id'];
    $origMain = (string) $firstProduct['main_image'];
    $origSecond = Product::getSecondaryImage($pid);
    Product::syncGalleryImages($pid, $origMain, 'products/headset.png', (string) $firstProduct['name']);
    $addedSecond = Product::getSecondaryImage($pid);
    Product::syncGalleryImages($pid, $origMain, null, (string) $firstProduct['name'], true);
    $removedSecond = Product::getSecondaryImage($pid);
    if ($origSecond !== null) {
        Product::syncGalleryImages($pid, $origMain, $origSecond, (string) $firstProduct['name']);
    }
    $galleryOk = ($addedSecond === 'products/headset.png' && $removedSecond === null);
}
assertTest("Gestion jusqu'à 2 photos par produit (ajout, lecture, suppression)", $galleryOk);

// 12. Product payload normalization & FileUpload clear server-size error
$normalized = \App\Controllers\Admin\ProductController::normalizePayload([
    'name' => 'Sac Premium',
    'price' => "25 000 FCFA",
    'sale_price' => "19\u{00A0}500,5",
    'stock' => ' 12 ',
    'sku' => '',
], true);
assertTest(
    "Normalisation prix/stock/SKU auto sur création produit",
    $normalized['price'] === '25000'
        && $normalized['sale_price'] === '19500.5'
        && $normalized['stock'] === '12'
        && preg_match('/^SAC-\d{4,5}$/', (string) $normalized['sku']) === 1
);

$iniErrMsg = '';
try {
    FileUpload::storeImage(
        ['name' => 'big.jpg', 'tmp_name' => '', 'error' => UPLOAD_ERR_INI_SIZE, 'size' => 0],
        sys_get_temp_dir(),
        'products',
        'prod',
        8388608,
        'image'
    );
} catch (ValidationException $ve) {
    $iniErrMsg = (string) ($ve->errors()['image'] ?? '');
}
assertTest(
    "FileUpload renvoie un message précis en français si l'image dépasse upload_max_filesize",
    str_contains($iniErrMsg, 'trop volumineuse')
);

// 13. Customisation amount normalization & WhatsApp receipt without product_id
$customNormOk = \App\Controllers\Admin\CustomController::normalizeAmount("10 000 FCFA") === '10000'
    && \App\Controllers\Admin\CustomController::normalizeAmount("5\u{00A0}500,5") === '5500.5';
$customReceiptUrl = Order::whatsappReceiptUrl([
    'order_number' => 'EB-VNT-20261231-ABCDE',
    'customer_firstname' => 'Moussa',
    'customer_lastname' => 'Diop',
    'customer_phone' => '774731493',
    'payment_method' => 'wave',
    'total' => 10000,
    'created_at' => date('Y-m-d H:i:s'),
    'items' => [[
        'product_id' => null,
        'product_name' => 'Customisation : Marbre Noir & Or (PC Portable)',
        'quantity' => 1,
        'total_price' => 10000,
    ]],
]);
assertTest(
    "Enregistrement customisation : normalisation montant et reçu WhatsApp sans product_id",
    $customNormOk
        && str_starts_with($customReceiptUrl, 'https://wa.me/221774731493?text=')
        && str_contains(rawurldecode($customReceiptUrl), 'Customisation : Marbre Noir')
        && str_contains(rawurldecode($customReceiptUrl), 'Merci pour votre confiance')
);

echo "\n=========================================\n";
echo "RÉSULTAT : {$passed}/{$total} tests validés avec succès !\n";
echo "=========================================\n";
exit($passed === $total ? 0 : 1);
