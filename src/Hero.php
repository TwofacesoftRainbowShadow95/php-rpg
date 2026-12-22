<?php

require_once __DIR__ . '/Figure.php';

class Hero extends Figure
{
    protected int $level;
    protected int $xp;

    public function __construct(string $name)
    {
        $this->level = 1;
        $this->xp = 0;
        parent::__construct($name, 30, 30, 8, 3);
    }

    public function getLevel(): int
    {
        return $this->level;
    }

    public function getXp(): int
    {
        return $this->xp;
    }

    public function gainXp(int $amount): void
    {
        $this->xp = max(0, $this->xp + $amount);
    }
}
