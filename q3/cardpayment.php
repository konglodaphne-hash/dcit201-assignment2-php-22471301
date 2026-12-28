<?php
declare(strict_types=1);
require_once __DIR__ . '/paymentmethod.php';
class cardpayment implements paymentmethod
{ private string $lastfour;

    public function __construct(string $cardnumber)
    {$digits = preg_replace('/\D+/', '', $cardnumber) ?? '';

        if (strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must have at least 4 digits.');
        }

        $this->lastFour = substr($digits, -4);

    }
    public function getname(): string
    { return 'return card ending in : '. $this->lastFour;
        // TODO: Implement getname() method.
    }
    public function getfee(float $amount): float
    {return round($amount*0.025,2);
        // TODO: Implement getfee() method.
    }

}