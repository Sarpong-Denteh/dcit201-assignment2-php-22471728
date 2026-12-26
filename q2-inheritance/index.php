<?php
declare(strict_types=1);

// Name: DENTEH SARPONG | Student ID: 22471728 | Question: Q2 Inheritance

require_once __DIR__ . '/Product.php';

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2026-10-01');
$freshFood = new FoodItem('Fresh Milk', 18.5, 'FD-002', '2027-02-20');
$laptop = new ElectronicItem('Laptop', 3500.0, 'EL-001', 24);
$phone = new SmartPhone('Campus Phone X', 2400.0, 'PH-001', 12, 128);

$today = '2026-12-26';
echo "Expired food: {$expiredFood->getSummary()} | isExpired: " . ($expiredFood->isExpired($today) ? 'yes' : 'no') . "\n";
echo "Fresh food: {$freshFood->getSummary()} | isExpired: " . ($freshFood->isExpired($today) ? 'yes' : 'no') . "\n";
echo "Electronic: {$laptop->getSummary()}\n";
echo "Phone: {$phone->getSummary()}\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount: {$phone->getSummary()}\n";
echo 'SmartPhone instanceof SmartPhone: ' . ($phone instanceof SmartPhone ? 'yes' : 'no') . "\n";
echo 'SmartPhone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'yes' : 'no') . "\n";
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent class: ' . get_parent_class($phone) . "\n";
