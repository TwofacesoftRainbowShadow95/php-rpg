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

    public function getName()
    {
        return $this->name;
    }

    public function getHp()
    {
        return $this->hp;
    }

    public function getMaxHp()
    {
        return $this->maxHp;
    }

    public function getAttack()
    {
        return $this->attack;
    }

    public function getDefence()
    {
        return $this->defence;
    }

    public function takeDamage(int $damage)
    {
        return $this->hp = $hp - $damage;
    }

    public function isDefeated(): bool
    {
        if ($this->hp <= 0) {
            return true;
        } else {
            return false;
        }
    }
}
