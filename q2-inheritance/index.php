<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 2: Inheritance
*/

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    date('Y-m-d', strtotime('-1 day'))
);
$milk = new FoodItem(
    "Fresh Milk",
    25.00,
    "FD-002",
    date('Y-m-d', strtotime('+10 days'))
);

$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    3200.00,
    "SP-001",
    12,
    256
);

echo "PRODUCT SUMMARIES:\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nEXPIRY TESTS:\n";

$today = date('Y-m-d');

echo "Rice expired: ";
var_dump($rice->isExpired($today));

echo "Milk expired: ";
var_dump($milk->isExpired($today));

echo "\nSMARTPHONE DISCOUNT:\n";

echo "Original price: GHS " .
    number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS " .
    number_format($phone->getPrice(), 2) . "\n";

echo "\nINHERITANCE TESTS:\n";

echo "Is Smartphone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "Is Smartphone a Product? ";
var_dump($phone instanceof Product);

echo "SmartPhone parent class: ";
echo get_parent_class($phone) . "\n";
