<?php
// Nana-Nhyira Ennepa Owusu(22475359)
declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-21';

$expiredMilk = new FoodItem('Fresh Milk 1L', 28.0, 'FD-010', '2026-11-30');
$freshRice   = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2027-06-15');
$monitor     = new ElectronicItem('Campus Monitor 24"', 1850.0, 'EL-012', 12);
$phone       = new SmartPhone('Pixel 9', 6500.0, 'SP-201', 24, 256);

$items = [$expiredMilk, $freshRice, $monitor, $phone];

echo "--- Product Summaries ---\n";
foreach ($items as $item) {
    echo $item->getSummary() . "\n";
}

echo "\n--- Expiry Checks (as of {$today}) ---\n";
echo $expiredMilk->getSku() . ' expired? ' . ($expiredMilk->isExpired($today) ? 'Yes' : 'No') . "\n";
echo $freshRice->getSku()   . ' expired? ' . ($freshRice->isExpired($today)   ? 'Yes' : 'No') . "\n";

echo "\n--- Discount on SmartPhone ---\n";
$phone->applyDiscount(15.0);
echo "After 15% discount: " . $phone->getSummary() . "\n";

echo "\n--- Inheritance Checks ---\n";
echo 'Is $phone an instance of SmartPhone? '   . ($phone instanceof SmartPhone   ? 'Yes' : 'No') . "\n";
echo 'Is $phone an instance of ElectronicItem? ' . ($phone instanceof ElectronicItem ? 'Yes' : 'No') . "\n";
echo 'Is $phone an instance of Product? '        . ($phone instanceof Product        ? 'Yes' : 'No') . "\n";

echo 'Parent of SmartPhone: '   . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";
echo 'Parent of FoodItem: '       . get_parent_class(FoodItem::class) . "\n";
