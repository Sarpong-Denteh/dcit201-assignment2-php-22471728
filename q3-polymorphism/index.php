<?php
declare(strict_types=1);

// Name: DENTEH SARPONG | Student ID: 22471728 | Question: Q3 Polymorphism

require_once __DIR__ . '/Payment.php';

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4539123456789012'),
    new CashPayment(),
    new BankTransfer('GCB'),
];

$totalFees = 0.0;
foreach ($payments as $payment) {
    $line = checkout($payment, 200.0);
    echo $line . "\n";
    $totalFees += $payment->getFee(200.0);
}

echo 'Total fees for all methods: GHS ' . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $error) {
    echo "Invalid mobile money test: {$error->getMessage()}\n";
}
