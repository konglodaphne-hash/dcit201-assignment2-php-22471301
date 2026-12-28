<?php
declare(strict_types=1);

namespace JetBrains\PhpStorm;
class studentrecord
{
    private array $scores = [];

    public function __construct(public readonly string $studentid, private string $name)
    {
        if (preg_match('/^\d{8}$/', $this->studentid) !== 1) {
            throw new \http\Exception\InvalidArgumentException("student id must be exactly 8 digits");
        }
        $this->setname($this->name);

    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw \http\Exception\InvalidArgumentException("student name cannot be empty");
        }
        $this->name = $trimmed;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    public function addscore(string $coursecode, float $score): bool
    {

    }

}