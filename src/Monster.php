<?php

require_once __DIR__ . '/Figure.php';

class Monster extends Figure
{
    protected int $xpReward;

    public function __construct(string $name, int $hp, int $maxHp, int $attack, int $defence, int $xpReward)
    {
        $this->xpReward = $xpReward;
        parent::__construct($name, $hp, $maxHp, $attack, $defence);
    }

    public function getXpReward(): int
    {
        return $this->xpReward;
    }
}
