<?php
declare(strict_types=1);
trait timestampable
{public function stamp(string $date): string
{ return 'generated on' . $date;

}

}