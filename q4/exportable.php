<?php
declare(strict_types=1);
interface exportable
{ public function export(array $rows): string;
    public function getfileextension(): string;

}