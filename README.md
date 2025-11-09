# Laravel Battle Simulator API

This project is a simple turn-based battle simulator API built with Laravel. It allows you to simulate battles between two custom characters or select from preset character archetypes, such as Warrior and Mage. Each character has attributes including health, attack, defense, speed, luck, and critical chance. The API takes character details and a random seed as input, then executes a series of turns until one character wins.

## Features

- **Battle Simulation**: Simulate a turn-based fight between two customizable characters.
- **Character Presets**: Instantly use pre-configured character builds (e.g., Warrior, Mage).
- **Deterministic Results**: Specify a seed for repeatable, testable outcomes.
- **Battle Log**: Get a detailed log of each action in the fight, including damage, critical hits, misses, and remaining health.

## API Usage

### Endpoint

```
POST /api/battle
```

### Request Body (JSON)

```json
{
  "attacker": {
    "name": "Warrior",
    "health": 100,
    "attack": 15,
    "defense": 10,
    "speed": 8,
    "luck": 5,
    "criticalChance": 10
  },
  "defender": {
    "name": "Mage",
    "health": 80,
    "attack": 18,
    "defense": 6,
    "speed": 12,
    "luck": 12,
    "criticalChance": 20
  },
  "seed": 1234
}
```

### Response

- `attacker`: Final state of the attacker.
- `defender`: Final state of the defender.
- `logs`: Array of strings, each describing an action in the fight.
- `winner`: The character who won.

#### Example

```json
{
  "attacker": { ... },
  "defender": { ... },
  "logs": [
    "Warrior attacks Mage for 12 damage. Mage has 68 health left. Warrior has 100 health left.",
    "Mage attacks Warrior for 8 damage. Warrior has 92 health left. Mage has 68 health left."
    // ...
  ],
  "winner": { ... }
}
```

## Setup & Running

You can run the project using a traditional PHP environment or with [Laravel Sail](https://laravel.com/docs/sail), Laravel’s built-in Docker environment.

### Option 1: Sail (Recommended for local development)

1. Clone the repository.
2. Copy `.env.example` to `.env` and configure as needed.
3. Make sure you have [Docker](https://www.docker.com/get-started/) installed and running.
4. Start the application with:

   ```
   ./vendor/bin/sail up
   ```
5. The app will be available at http://localhost (or the port you have configured).

*You can run artisan, composer, npm, and other commands via Sail, for example:*

```
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan serve
```

### Option 2: Native PHP environment

1. Clone the repository.
2. Install dependencies with `composer install`.
3. Copy `.env.example` to `.env` and configure as needed.
4. Run the development server: `php artisan serve`

## Project Structure

- `app/Domain/Character.php`: Character model and attack logic.
- `app/Domain/BattleLog.php`: Records and formats the battle log.
- `app/Domain/CharacterPresets.php`: Preset character types.
- `app/Http/Controllers/BattleController.php`: Handles battle simulation requests.
- `routes/api.php`: API route definition.

## License

This project is open-source and distributed under the [MIT License](https://opensource.org/licenses/MIT).

## Credits

Built with [Laravel](https://laravel.com).  
Created for demonstration and educational purposes.
