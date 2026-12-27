<?php

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/Checkout.php';

$amount = 200.00;

/** @var PaymentMethod[] $methods */
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111-2222-3333-4444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

echo "--- Checkout Results (GHS " . number_format($amount, 2) . ") ---\n";

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal of all fees: GHS %.2f\n", $totalFees);

echo "\n--- Invalid Mobile Money Validation ---\n";
try {
    $invalid = new MobileMoney(Network::Telecel, '233241234567');
    echo "ERROR: Invalid mobile money number was accepted ({$invalid->getName()}).\n";
} catch (\InvalidArgumentException $e) {
    echo "Caught invalid mobile money number: " . $e->getMessage() . "\n";
}
