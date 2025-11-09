<?php

namespace App\Domain;

class CharacterPresets
{
    public static function getPresets(): array
    {
        return [
            'warrior' => new Character('Warrior', 100, 10, 10, 10, 10, 10),
            'mage' => new Character('Mage', 100, 10, 10, 10, 10, 10),
        ];
    }
}
