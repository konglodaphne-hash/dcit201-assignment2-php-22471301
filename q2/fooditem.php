<?php

declare(strict_types=1);

namespace JetBrains\q2;

class fooditem extends Product
{
   public function __construct(string $name, float $price, string $sku, private string $expirydate)
   {
       parent::__construct($name,$price, $sku);
       $date = DateTimeImmutable::createFromFormat('Y-m-d', $expirydate);
       if ($date === false || $date->format('Y-m-d') !== $expirydate) {
           throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
       }
       $this->expirydate = $expirydate;

   }
   public function isexpired(string $today): bool
   {
      $todaydate = DateTimeImmutable::createFromFormat('Y-m-d', $today);
       if ($todaydate === false || $todaydate->format('Y-m-d') !== $today) {
           throw new InvalidArgumentException('Today date must be in Y-m-d format.');
       }

       return $this->expiryDate < $todaydate->format('Y-m-d');
   }

   public function getfoodsummary() : string
   {
       return parent::getsummary(). " | expires: {$this->expirydate}";
   }
}