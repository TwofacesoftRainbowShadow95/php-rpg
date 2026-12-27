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
        parent::__construct($name, hp: 30, maxHp: 30, attack: 8, defence: 3);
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
        $this->xp = $this->xp + $amount;
        while ($this->xp >= $this->getXpForNextLevel()) {
            $this->levelUp();
        }
    }

    public function getXpForNextLevel(): int
    {
        return $this->level * 20;
    }

    protected function levelUp(): void
    {
        $this->level += 1;
        $this->maxHp += 5;
        $this->hp = $this->maxHp;
        $this->attack += 2;
        $this->defence += 1;
    }
}
