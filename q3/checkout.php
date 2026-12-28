<?php
declare(strict_types=1);
require_once __DIR__ . '/paymentmethod.php';
function checkout(paymentmethod $method, float $amount): string
{$fee = $method->getfee($amount);
    $total = $amount + $fee;

    return sprintf('method: %s | amount: ghs %.2f | total: ghs %.2f', $method->getname(), $amount, $fee, $total);

}