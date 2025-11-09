<?php

namespace App\Domain;

use App\Domain\BattleLog;

class Character
{
    public function __construct(
        public string $name,
        public int $health,
        public int $attack,
        public int $defense,
        public int $speed,
        public int $luck,
        public int $criticalChance,
    ) {}

    public function attack(Character $target): BattleLog
    {
        $damage = $this->attack - $target->defense + rand(0, $this->luck);
        $critical = false;
        $missed = false;

        if (rand(0, 100) < $this->criticalChance) {
            $damage *= 2;
            $critical = true;
        }

        if (rand(0, 100) > $target->luck) {
            $missed = true;
        }

        $target->health -= $damage;

        return new BattleLog($this, $target, $damage, $critical, $missed);
    }
}
