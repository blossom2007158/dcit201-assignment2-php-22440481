<?php
// Name: Iibimiteeny Blossom aliodi
// Student ID: 22440481
// Question 2
declare(strict_types=1);
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-31');
$milk = new FoodItem('Fresh Milk 1L', 18.5, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 150, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 1800, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-29';
echo "Rice: " . ($rice->isExpired($today) ? 'expired' : 'not expired') . "\n";
echo "Milk: " . ($milk->isExpired($today) ? 'expired' : 'not expired') . "\n";

$phone->applyDiscount(10);
echo "After discount: {$phone->getSummary()}\n";

echo 'Phone is a Product: ' . var_export($phone instanceof Product, true) . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";