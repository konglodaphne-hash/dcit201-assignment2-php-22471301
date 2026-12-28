<?php

declare(strict_types=1);

namespace JetBrains\q2;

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