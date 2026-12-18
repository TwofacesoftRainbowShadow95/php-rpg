<?php

require_once 'Figure.php';

class Hero extends Figure
{
    public int $level = 1;
    public int $xp = 0;

    public function __construct($string $name)
    {
        return parent::__construct($name, 30, 8, 3); // Start Attributes of the Warrior
    }
}