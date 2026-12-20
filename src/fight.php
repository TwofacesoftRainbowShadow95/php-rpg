<?php
require_once __DIR__ . '/Figure.php';
// require_once __DIR__ . '/Hero.php';
// require_once __DIR__ . '/Monster.php';

function calculateDamage(): int
{
    $attacker = new Figure();
    $defender = new Figure();

    if ($defender->takeDaamage()) {
        # code...
    }

    return $damage;
}

function attack(): void {}
