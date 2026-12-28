<?php
declare(strict_types=1);
require_once __DIR__ . '/network.php';
require_once __DIR__ . '/mobilemoney.php';
require_once __DIR__ . '/cardpayment.php';
require_once __DIR__ . '/cashpayment.php';
require_once __DIR__ . '/banktransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

/** @var PaymentMethod[] $payments */
$payments = [
    new mobilemoney(network::mtn, '0241234567'),
    new cardpayment('4111222233334444'),
    new cashpayment(),
    new banktransfer('CalBank'),
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
    $totalFees += $payment->getfee($amount);
}

echo sprintf("Total of all fees: GHS %.2f\n", $totalFees);

try {
    new mobilemoney(network::telecel, '241234567');
} catch (InvalidArgumentException $e) {
    echo 'Rejected invalid mobile money number: ' . $e->getMessage() . "\n";
}