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
    $defender->takeDamage($damage); // eine Variable wie "$newDefenderHp = " ist nicht nötig? O.o fascinating O.o ^^
    return $damage;
}
