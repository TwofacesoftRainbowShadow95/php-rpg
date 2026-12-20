<?php
require_once __DIR__ . '/Figure.php';

function calculateDamage(Figure $attacker, Figure $defender): int
{
    $damage = max(1, $attacker->getAttack() - $defender->getDefence());
    return $damage;
}

function attack(Figure $attacker, Figure $defender): int
{
    $damage = calculateDamage($attacker, $defender);
    $newDefenderHp = $defender->takeDamage($damage);
    return $damage;
}
