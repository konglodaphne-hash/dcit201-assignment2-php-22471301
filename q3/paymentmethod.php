<?php
declare(strict_types=1);
interface paymentmethod
{ public function getname(): string;

public function getfee(float $amount): float;

}