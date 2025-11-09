<?php

namespace App\Http\Controllers;

use App\Domain\Character;
use App\Domain\CharacterPresets;
use Illuminate\Http\Request;

class BattleController extends Controller
{
    public function battle(Request $request)
    {
        $data = $request->validate(
            [
                'attacker.name' => 'required|string|max:255',
                'attacker.health' => 'required|integer|min:0',
                'attacker.attack' => 'required|integer|min:0',
                'attacker.defense' => 'required|integer|min:0',
                'attacker.speed' => 'required|integer|min:0',
                'attacker.luck' => 'required|integer|min:0',
                'attacker.criticalChance' => 'required|integer|min:0',
                'defender.name' => 'required|string|max:255',
                'defender.health' => 'required|integer|min:0',
                'defender.attack' => 'required|integer|min:0',
                'defender.defense' => 'required|integer|min:0',
                'defender.speed' => 'required|integer|min:0',
                'defender.luck' => 'required|integer|min:0',
                'defender.criticalChance' => 'required|integer|min:0',
                'seed' => 'required|integer|min:0',
            ]
        );

        srand($data['seed']);

        $attacker = new Character($data['attacker']['name'], $data['attacker']['health'], $data['attacker']['attack'], $data['attacker']['defense'], $data['attacker']['speed'], $data['attacker']['luck'], $data['attacker']['criticalChance']);
        $defender = new Character($data['defender']['name'], $data['defender']['health'], $data['defender']['attack'], $data['defender']['defense'], $data['defender']['speed'], $data['defender']['luck'], $data['defender']['criticalChance']);

        $logs = [];

        while ($attacker->health > 0 && $defender->health > 0) {
            $log = $attacker->attack($defender);
            $logs[] = $log->getLog();
            $log = $defender->attack($attacker);
            $logs[] = $log->getLog();
        }

        return response()->json([
            'attacker' => $attacker,
            'defender' => $defender,
            'logs' => $logs,
            'winner' => $attacker->health > 0 ? $attacker : $defender,
        ]);
    }
}