<?php

use App\Http\Controllers\BattleController;
use Illuminate\Support\Facades\Route;

Route::post('/battle', [BattleController::class, 'battle']);