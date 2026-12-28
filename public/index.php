<?php

require_once __DIR__ . '/../src/Figure.php';
require_once __DIR__ . '/../src/Hero.php';
require_once __DIR__ . '/../src/Monster.php';
require_once __DIR__ . '/../src/fight.php';

// $goblin = new Figure('Goblin', 20, 20, 6, 1);

// $goblin->takeDamage(5);
// echo $goblin->getHp(), PHP_EOL;                 // erwartet: 15
// var_dump($goblin->isDefeated());       // erwartet: bool(false)

// $goblin->takeDamage(100);
// echo $goblin->getHp(), PHP_EOL;                 // erwartet: 0
// var_dump($goblin->isDefeated());       // erwartet: bool(true)

// $hero = new Hero('Aldric');
// echo $hero->getName() . ' Level ' . $hero->getLevel() . ' HP ' . $hero->getHp() . PHP_EOL;
// // erwartet: Aldric Level 1 HP 30

// $hero = new Hero('Aldric');
// $goblin = new Monster('Goblin', 20, 20, 6, 1, 10);   // letzter Wert: Erfahrung

// echo $hero->getName() . ' (Level ' . $hero->getLevel() . ') hat ' . $hero->getHp() . ' HP' . PHP_EOL;
// echo $goblin->getName() . ' gibt ' . $goblin->getXpReward() . ' XP' . PHP_EOL;
// $hero->takeDamage(5);        // geerbt aus Figure
// echo 'Heros HP: ' . $hero->getHp() . PHP_EOL;         // erwartet: 25

// $hero = new Hero('Aldric');
// $goblin = new Monster('Goblin', 20, 20, 6, 1, 10);

// echo attack($hero, $goblin) . PHP_EOL;     // erwartet: 7
// echo $goblin->getHp() . PHP_EOL;           // erwartet: 13
// echo attack($goblin, $hero) . PHP_EOL;     // erwartet: 3
// echo $hero->getHp() . PHP_EOL;             // erwartet: 27

// $hero = new Hero('Aldric');
// $goblin = new Monster(name: 'Goblin', hp: 20, maxHp: 20, attack: 6, defence: 1, xpReward: 10);

// for ($i = 1; $i <= 4; $i++) {
//     $result = fightRound($hero, $goblin);
//     print_r($result);
//     var_dump($result['monsterDefeated']);
//     var_dump($result['heroDefeated']);
//     echo 'Monster defeated: ' . ($result['monsterDefeated'] ? 'yes' : 'no') . PHP_EOL;
//     echo 'Hero defeated: ' . ($result['heroDefeated'] ? 'yes' : 'no') . PHP_EOL;
//     echo 'Aldaric: ' . $hero->getHp() . ' HP, Goblin: ' . $goblin->getHp() . ' HP' . PHP_EOL;
// }
// echo 'XP of the Hero: ' . $hero->getXp() . PHP_EOL;

// $hero = new Hero('Aldric');
// $hero->gainXp(10);
// echo $hero->getLevel() . ' / ' . $hero->getXp() . PHP_EOL;       // erwartet: 1 / 10

// $hero->gainXp(10);
// echo $hero->getLevel() . ' / ' . $hero->getHp() . '/' . $hero->getMaxHp() . PHP_EOL;   // erwartet: 2 / 35/35
// echo $hero->getAttack() . ' / ' . $hero->getDefence() . PHP_EOL;                      // erwartet: 10 / 4

// $hero2 = new Hero('Test');
// $hero2->gainXp(100);
// echo $hero2->getLevel() . ' / ' . $hero2->getMaxHp() . PHP_EOL;  // erwartet: 6 / 55
// echo $hero2->getAttack() . ' / ' . $hero2->getDefence() . PHP_EOL;   // erwartet: 18 / 8

// $hero = new Hero('Aldric');
// echo $hero->getXpForNextLevel() . PHP_EOL;   // erwartet: 20
// echo $hero->getXpForNextLevel() . PHP_EOL;   // erwartet: wieder 20
// echo $hero->getLevel() . ' / ' . $hero->getXp() . PHP_EOL;   // erwartet: 1 / 0

// $hero = new Hero('Aldric');

// $goblin1 = new Monster('Goblin', 20, 20, 6, 1, 10);
// for ($i = 1; $i <= 3; $i++) {
//     $result = fightRound($hero, $goblin1);
// }
// echo $result['levelsGained'] . ' / ' . $hero->getLevel() . ' / ' . $hero->getXp() . PHP_EOL;
// // erwartet: 1 / 1 ... also: 0 / 1 / 10

// $goblin2 = new Monster('Goblin', 20, 20, 6, 1, 10);
// for ($i = 1; $i <= 3; $i++) {
//     $result = fightRound($hero, $goblin2);
// }
// echo $result['levelsGained'] . ' / ' . $hero->getLevel() . ' / ' . $hero->getXp() . PHP_EOL;
// // erwartet: 1 / 2 / 20

// $hero = new Hero('Aldric');
// $boss = new Monster('Boss', hp: 10, maxHp: 10, attack: 6, defence: 1, xpReward: 100);
// fightRound($hero, $boss);                  // Runde 1: Boss hat noch 3 HP
// $result = fightRound($hero, $boss);        // Runde 2: Boss fällt
// echo $result['levelsGained'] . ' / ' . $hero->getLevel() . PHP_EOL;   // erwartet: 5 / 6

require_once __DIR__ . '/../src/data.php';

$a = createMonster(0);
$b = createMonster(0);
$a->takeDamage(15);

echo $a->getName() . ' ' . $a->getHp() . '/' . $a->getMaxHp() . PHP_EOL;   // erwartet: Goblin 5/20
echo $b->getName() . ' ' . $b->getHp() . '/' . $b->getMaxHp() . PHP_EOL;   // erwartet: Goblin 20/20
echo createMonster(2)->getXpReward() . PHP_EOL;                              // erwartet: 25