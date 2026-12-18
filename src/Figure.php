<?php

class Figure
{
    protected string $name;
    protected int $hp;
    protected int $maxHp;
    protected int $attack;
    protected int $defence;

    public function __construct(string $name, int $hp, int $maxHp, int $attack, int $defence)
    {
        $this->name = $name;
        $this->hp = $hp;
        $this->maxHp = $maxHp;
        $this->attack = $attack;
        $this->defence = $defence;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getHp(): int
    {
        return $this->hp;
    }

    public function getMaxHp(): int
    {
        return $this->maxHp;
    }

    public function getAttack(): int
    {
        return $this->attack;
    }

    public function getDefence(): int
    {
        return $this->defence;
    }

    public function takeDamage(int $damage): void
    {
        $this->hp = max(0, $this->hp - $damage); // max(0, ...) ersetzt einen negativen Wert durch 0
    }

    public function isDefeated(): bool
    {
        return $this->hp <= 0;
    }
}
