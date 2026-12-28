<?php

declare(strict_types=1);



require_once __DIR__ . '/Product.php';
class electronicitem extends Product
{
  public function __construct(string $name, float $price, string $sku, protected int $warrrantymonths)
  {
     parent::__construct($name, $price, $sku);
  }
  public function getelectronicsummary() : string
  {
     return parent::getsummary()." | warrsnty : {$this->warrrantymonths} months";
  }
}