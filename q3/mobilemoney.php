<?php
declare(strict_types=1);

require_once __DIR__ . '/network.php';
require_once __DIR__ . '/paymentmethod.php';
class mobilemoney implements paymentmethod
{  private string $phone;
public function __construct(private network $network, string $phone)
{
    $cleaned = preg_replace('/\s+/', '', trim($phone)) ?? '';

    if (!preg_match('/^0\d{9}$/', $cleaned)) {
        throw new InvalidArgumentException(
            'Invalid mobile money number: must be 10 digits starting with 0.'
        );
    }
    $this->phone = $cleaned;

 }
 public function getname(): string
 { return sprintf('mobile money : (%s - %s)', $this->network->value, $this->phone);
     // TODO: Implement getname() method.
 }
 public function getfee(float $amount): float
 {return round($amount*0.01, 2);
     // TODO: Implement getfee() method.
 }



}