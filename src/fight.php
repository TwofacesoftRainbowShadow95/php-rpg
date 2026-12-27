<?php
require_once __DIR__ . '/Figure.php';
require_once __DIR__ . '/Hero.php';
require_once __DIR__ . '/Monster.php';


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

function fightRound(Hero $hero, Monster $monster): array
{

    if ($monster->isDefeated() || $hero->isDefeated()) {
        return
            [
                'heroDamage' => 0,
                'monsterDamage' => 0,
                'monsterDefeated' => $monster->isDefeated(),
                'heroDefeated' => $hero->isDefeated(),
                'xpGained' => 0,
                'levelsGained' => 0
            ];
    }

    $monsterDamage = 0;
    $xpGained = 0;
    $levelsGainedBefore = $hero->getLevel();
    $levelsGainedAfter = 0;

    $heroDamage = attack($hero, $monster);

    if ($monster->isDefeated()) {
        $xpGained = $monster->getXpReward();
        $hero->gainXp($xpGained);
        $levelsGainedAfter = $hero->getLevel() - $levelsGainedBefore;
    } else {
        $monsterDamage = attack($monster, $hero);
    }
    return
        [
            'heroDamage' => $heroDamage,
            'monsterDamage' => $monsterDamage,
            'monsterDefeated' => $monster->isDefeated(),
            'heroDefeated' => $hero->isDefeated(),
            'xpGained' => $xpGained,
            'levelsGained' => $levelsGainedAfter
        ];
}
