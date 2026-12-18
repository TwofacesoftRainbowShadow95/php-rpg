<?php

class Figure
{
    protected string $name;
    protected int $hp;
    protected int $maxHp;
    protected int $attack;
    protected int $defence;

    public function __construct(string $name, int $hp, int $attack, int $defence)
    {
        $this->name = $name;
        $this->hp = $hp;
        $this->attack = $attack;
        $this->defence = $defence;
    }

    public function __set($name, $value)
    {
        throw new \Exception('Not implemented');
    }

    public function isDefeated(): bool
    {
        return $this->hp <= 0;
    }

    public function takesDamage(int $damage): void
    {
        $this->hp = max(0, $this->hp - $damage);
    }
}
