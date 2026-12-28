<?php

require_once __DIR__ . '/Monster.php';

// array[
//     '0' => [$Goblin = new Monster(hp:20, maxHp:20, attack:6, defence:1, xpReward:10)],
//     '1'=> [$Wolf = new Monster(hp:28, maxHp:28, attack:8, defence:2, xpReward:15)],
//     '2' => [$Ork = new Monster(hp:36, maxHp:36, attack:9, defence:3, xpReward:25)]
//     ];

function getMonsterTemplates(): array
{
    return [
        [
            'name' => 'Goblin',
            'hp' => 20,
            'maxHp' => 20,
            'attack' => 6,
            'defence' => 1,
            'xpReward' => 10
        ],

        [
            'name' => 'Wolf',
            'hp' => 28,
            'maxHp' => 28,
            'attack' => 8,
            'defence' => 2,
            'xpReward' => 15
        ],

        [
            'name' => 'Ork',
            'hp' => 36,
            'maxHp' => 36,
            'attack' => 9,
            'defence' => 3,
            'xpReward' => 25
        ]
    ];
}

function createMonster(int $index): Monster
{
    $templates = getMonsterTemplates();
    $t = $templates[$index];
    return new Monster(name: $t['name'], hp: $t['hp'], maxHp: $t['maxHp'], attack: $t['attack'], defence: $t['defence'], xpReward: $t['xpReward']);
}
