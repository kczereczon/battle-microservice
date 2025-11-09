<?php

test('battle works as expected', function () {
    $response = $this->post('/api/battle', [
        'attacker' => [
            'name' => 'Warrior',
            'health' => 100,
            'attack' => 10,
            'defense' => 5,
            'speed' => 8,
            'luck' => 5,
            'criticalChance' => 10,
        ],
        'defender' => [
            'name' => 'Mage',
            'health' => 100,
            'attack' => 10,
            'defense' => 5,
            'speed' => 8,
            'luck' => 5,
            'criticalChance' => 10,
        ],
        'seed' => 12345,
    ]);

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'attacker',
        'defender',
        'logs',
        'winner',
    ]);
});