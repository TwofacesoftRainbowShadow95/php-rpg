<?php

require_once __DIR__ . '/Figure.php';

class Hero extends Figure
{
    protected int $level;

    public function __construct(string $name)
    {
        $this->level = 1;
        return parent::__construct($name, 30, 30, 8, 3);
    }

    public function getLevel(): int
    {
        return $this->level;
    }
}
