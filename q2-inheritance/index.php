<?php
declare(strict_types=1);
// Name: Bernard Owusu Frimpong | Student ID: 22475387 | Question 2

require __DIR__ . '/products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 18.5, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 150, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 1800, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-22'; // fixed so the output is always the same
echo "\nChecked on $today:\n";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

$phone->applyDiscount(10);
echo "\nAfter 10% discount (price {$phone->getPrice()}):\n{$phone->getSummary()}\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    new FoodItem('Bread', 10, 'FD-003', '2026-02-30');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

echo "\nSmartPhone instanceof Product: " . ($phone instanceof Product ? 'yes' : 'no') . "\n";
$parent = get_parent_class($phone);
echo "Parent of SmartPhone: $parent\n";
echo "Parent of $parent: " . get_parent_class($parent) . "\n";
