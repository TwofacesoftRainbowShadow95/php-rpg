<?php

// php -S localhost:8888 -t public      Strg + C to exit     Terminalausgabe: [Wed Dec 30 22:38:00 2026] PHP 8.5.13 Development Server (http://localhost:8888) started

require_once __DIR__ . '/../src/data.php';
require_once __DIR__ . '/../src/fight.php';
require_once __DIR__ . '/../src/Figure.php';
require_once __DIR__ . '/../src/Hero.php';
require_once __DIR__ . '/../src/Monster.php';

session_start();

if (!isset($_SESSION['hero'], $_SESSION['monsterIndex'], $_SESSION['monster'])) {
    $_SESSION['hero'] = new Hero('Adalric');
    $_SESSION['monsterIndex'] = 0; // random_int(0, 2)
    $_SESSION['monster'] = createMonster($_SESSION['monsterIndex']);
}

$hero = $_SESSION['hero'];
// $hero->takeDamage(1);
$monster = $_SESSION['monster'];

echo '<p>Hero\'s name is ' . $hero->getName() . '.</p>';
echo '<p>Hero HP are ' . $hero->getHp() . '.</p>';
echo '<p>Monster\'s name is ' . $monster->getName() . '.</p>';
echo '<p>Monster HP are ' . $monster->getHp() . '.</p>';
