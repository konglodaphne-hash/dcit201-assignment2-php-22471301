<?php
declare(strict_types=1);
class cashpayment implements paymentmethod
{ public function getname(): string
{ return 'cash';
    // TODO: Implement getname() method.
}
public function getfee(float $amount): float
{ return 0.0;
    // TODO: Implement getfee() method.
}

}