<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BattleSpell;

class BattleSpellSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $battleSpells = [
            [
                'name' => 'Flicker',
                'description' => 'Teleports to a nearby location instantly. Great for escaping or engaging.',
                'cooldown' => 120,
            ],
            [
                'name' => 'Sprint',
                'description' => 'Increases movement speed for a short duration.',
                'cooldown' => 90,
            ],
            [
                'name' => 'Heal',
                'description' => 'Restores a portion of HP instantly.',
                'cooldown' => 90,
            ],
            [
                'name' => 'Punish',
                'description' => 'Deals true damage to jungle monsters and minions. Essential for junglers.',
                'cooldown' => 90,
            ],
            [
                'name' => 'Purify',
                'description' => 'Removes all debuffs and grants temporary immunity.',
                'cooldown' => 120,
            ],
            [
                'name' => 'Execute',
                'description' => 'Deals true damage based on missing enemy HP.',
                'cooldown' => 90,
            ],
            [
                'name' => 'Roar',
                'description' => 'Increases damage and reduces damage taken for a short time.',
                'cooldown' => 120,
            ],
            [
                'name' => 'Disrupt',
                'description' => 'Silences nearby enemies and reduces their movement speed.',
                'cooldown' => 90,
            ],
        ];

        foreach ($battleSpells as $spell) {
            BattleSpell::create($spell);
        }
    }
}
