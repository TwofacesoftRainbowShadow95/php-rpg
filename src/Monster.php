<?php

require_once __DIR__ . '/Figure.php';

class Monster extends Figure
{
    protected int $xpReward;


    // public function __construct(string $name)
    // {
    //     $this->xpReward = 3;
    //     return parent::__construct($name, 15, 15, 3, 1);
    // }

    public function __construct(string $name, int $hp, int $maxHp, int $attack, int $defence, $xpReward)
    {
        $this->xpReward = $xpReward;
        return parent::__construct($name, $hp, $maxHp, $attack, $defence);
    }

    public function getXpReward(): int
    {
        return $this->xpReward;
    }
}
