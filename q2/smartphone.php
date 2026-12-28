<?php
declare(strict_types=1);


require_once __DIR__ . '/electronicitem.php';
class smartphone extends electronicitem
{public function __construct(string $name, float $price, string $sku, int $warrantymonths,private int $storagegb)
{ parent::__construct($name, $price, $sku, $warrantymonths);

}
public function getphonesummary() : string
{return parent::getelectronicsummary(). " | storage: {$this->storagegb} gb";

}
}