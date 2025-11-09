<?php

namespace App\Domain;

class BattleLog
{
    public function __construct(
        public Character $attacker,
        public Character $defender,
        public int $damage,
        public bool $critical,
        public bool $missed,
    ) {}

    public function getLog(): string
    {
                
        $missedText = $this->missed ? 'Missed! ' : '';
        $criticalText = $this->critical ? 'Critical hit! ' : '';
        $damageText = $this->damage > 0 ? "for {$this->damage} damage. " : '';
        $defenderHealthText = $this->defender->health > 0 ? "{$this->defender->name} has {$this->defender->health} health left. " : '';
        $attackerHealthText = $this->attacker->health > 0 ? "{$this->attacker->name} has {$this->attacker->health} health left. " : '{$this->attacker->name} is dead. ';
        
        return "{$this->attacker->name} attacks {$this->defender->name} {$damageText}{$criticalText}{$missedText}{$defenderHealthText}{$attackerHealthText}";
    }
}