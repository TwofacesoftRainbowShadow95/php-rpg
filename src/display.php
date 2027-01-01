<?php
require_once __DIR__ . '/Figure.php';

function getHpPercent(Figure $figure): int
{
    $hp = $figure->getHp();
    $maxHp = $figure->getMaxHp();
    $percent = round($hp / $maxHp * 100);
    return $percent;
}
