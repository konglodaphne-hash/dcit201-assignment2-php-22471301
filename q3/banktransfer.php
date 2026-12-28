<?php
declare(strict_types=1);
require_once __DIR__ . '/paymentmethod.php';
class banktransfer implements paymentmethod
{public function __construct(private string $bankname)
{$this->bankname= trim($this->bankname);

}
public function getname(): string
{ return 'bank transfer('.$this->bankname.')';
    // TODO: Implement getname() method.
}
public function getfee(float $amount): float
{return 3.50;
    // TODO: Implement getfee() method.
}

}