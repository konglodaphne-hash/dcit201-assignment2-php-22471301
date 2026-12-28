<?php
declare(strict_types=1);
namespace JetBrains\q2;

require_once __DIR__ . '/fooditem.php';
require_once __DIR__ . '/electronicitem.php';
require_once __DIR__ . '/smartphone.php';

$today = '2026-12-28';

$expiredMilk = new fooditem('Fresh Milk 1L', 28.00, 'FD-010', '2026-11-15');
$validRice = new fooditem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$charger = new electronicitem('USB-C GaN Charger 65W', 180.00, 'EL-004', 12);
$phone = new smartphone('Pixel 9a', 4200.00, 'PH-101', 24, 256);

echo $expiredMilk->getfoodsummary() . "\n";
echo $validRice->getfoodsummary() . "\n";
echo $charger->getelectronicsummary() . "\n";
echo $phone->getphonesummary() . "\n";

echo 'Fresh Milk expired today? ' . ($expiredMilk->isexpired($today) ? 'Yes' : 'No') . "\n";
echo 'Jasmine Rice expired today? ' . ($validRice->isexpired($today) ? 'Yes' : 'No') . "\n";

$phone->applydiscount(15.0);
echo 'Phone after 15% discount: ' . $phone->getphonesummary() . "\n";
echo 'Phone instanceof SmartPhone: ' . ($phone instanceof smartphone ? 'true' : 'false') . "\n";
echo 'Phone instanceof ElectronicItem: ' . ($phone instanceof electronicitem ? 'true' : 'false') . "\n";
echo 'Phone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'Direct parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Direct parent of ElectronicItem: ' . get_parent_class(electronicitem::class) . "\n";