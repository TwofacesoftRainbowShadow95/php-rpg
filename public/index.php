<?php

// php -S localhost:8888 -t public      Strg + C to exit     Terminalausgabe: [Wed Dec 30 22:38:00 2026] PHP 8.5.13 Development Server (http://localhost:8888) started

require_once __DIR__ . '/../src/data.php';
require_once __DIR__ . '/../src/display.php';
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
//$hero->takeDamage(10);
$monster = $_SESSION['monster'];
$heroPercent = getHpPercent($hero);
$monsterPercent = getHpPercent($monster);
?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP RPG</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <main>
        <section class="card">
            <h2><?= htmlspecialchars($hero->getName()) ?></h2>
            <p>Level <?= $hero->getLevel() ?></p>
            <p> 💖 <?= $hero->getHp() ?> / <?= $hero->getMaxHp() ?></p>
            <div class="bar">
                <div class="bar-fill" style="width: <?= $heroPercent ?>%;"></div>
            </div>
        </section>
        <section class="card">
            <h2><?= htmlspecialchars($monster->getName()) ?></h2>

            <p> 💖 <?= $monster->getHp() ?> / <?= $monster->getMaxHp() ?></p>
            <div class="bar">
                <div class="bar-fill" style="width: <?= $monsterPercent ?>%;"></div>
            </div>
        </section>
    </main>
</body>

</html>