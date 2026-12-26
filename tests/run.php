<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

use App\Core\Database;
use App\Models\Cart;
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

echo "\n=========================================\n";
echo "RÉSULTAT : {$passed}/{$total} tests validés avec succès !\n";
echo "=========================================\n";
exit($passed === $total ? 0 : 1);
