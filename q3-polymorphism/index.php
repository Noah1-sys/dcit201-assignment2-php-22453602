<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 3: Polymorphism
*/

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}
echo "===== CAMPUS SHOP CHECKOUT =====\n\n";

$amount = 200.00;

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

echo "\nTotal Fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nINVALID MOBILE MONEY TEST:\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );
} catch (InvalidArgumentException $e) {
    echo "Caught exception: " . $e->getMessage() . "\n";
}
