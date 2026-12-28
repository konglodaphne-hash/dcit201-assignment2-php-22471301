<?php
declare(strict_types=1);

namespace JetBrains\q2;

class Product
{
    public function __construct(protected string $name, protected float $price,private string $sku)
    {
        $this->name = trim($this->name);
        $this->sku = trim($this->sku);
    }

    /**
     * @return float
     */
    public function getPrice(): float
    {
        return $this->price;
    }

    /**
     * @return string
     */
    public function getSku(): string
    {
        return $this->sku;
    }

    final public function getsummary(): string
    {
       return sprintf('%s (%s) -ghs %.2f', $this->name, $this->sku, $this->price);
    }

    public function applydiscount(float $percent) : void
    { $this->price = round($this->price*(1 - ($percent/100.00)) , 2);

    }
}