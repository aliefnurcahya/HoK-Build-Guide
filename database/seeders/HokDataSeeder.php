<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hero;
use App\Models\Item;
use App\Models\Arcana;
use App\Models\BattleSpell;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HokDataSeeder extends Seeder
{
    /**
     * Seed the database from scraped hok_data.json.
     */
    public function run(): void
    {
        $jsonPath = storage_path('app/hok_data.json');

        if (!file_exists($jsonPath)) {
            $this->command->error('hok_data.json not found! Run: php artisan hok:scrape');
            return;
        }

        $data = json_decode(file_get_contents($jsonPath), true);

        if (!$data) {
            $this->command->error('Failed to parse hok_data.json!');
            return;
        }

        $this->command->info('Seeding Battle Spells...');
        $this->seedBattleSpells($data['spells'] ?? []);

        // $this->command->info('Seeding Arcanas...');
        // $this->seedArcanas($data['arcanas'] ?? []);

        // $this->command->info('Seeding Items...');
        // $this->seedItems($data['items'] ?? []);

        $this->command->info('Seeding Heroes...');
        $this->seedHeroes($data['heroes'] ?? []);

        $this->command->info('HokDataSeeder completed successfully!');
    }

    private function seedBattleSpells(array $spells): void
    {
        if (empty($spells)) {
            $this->command->warn('  No spells data found, skipping.');
            return;
        }

        foreach ($spells as $spell) {
            if (empty($spell['name'])) continue;

            BattleSpell::updateOrCreate(
                ['name' => $spell['name']],
                [
                    'icon'        => $spell['icon'] ?? null,
                    'description' => 'A summoner spell used in Honor of Kings.',
                    'cooldown'    => 90,
                ]
            );
        }

        $this->command->info('  Seeded ' . count($spells) . ' battle spells.');
    }

    private function seedArcanas(array $arcanas): void
    {
        if (empty($arcanas)) {
            $this->command->warn('  No arcana data found, skipping.');
            return;
        }

        foreach ($arcanas as $arcana) {
            if (empty($arcana['name'])) continue;

            Arcana::updateOrCreate(
                ['slug' => $arcana['slug'] ?? Str::slug($arcana['name'])],
                [
                    'name'          => $arcana['name'],
                    'slug'          => $arcana['slug'] ?? Str::slug($arcana['name']),
                    'tier'          => $arcana['tier'] ?? '3',
                    'icon'          => $arcana['icon'] ?? null,
                    'stat_bonuses'  => [],
                    'gold_per_piece' => 120,
                    'max_stack'     => 10,
                    'description'   => 'Honor of Kings Arcana.',
                ]
            );
        }

        $this->command->info('  Seeded ' . count($arcanas) . ' arcanas.');
    }

    private function seedItems(array $items): void
    {
        if (empty($items)) {
            $this->command->warn('  No items data found, skipping.');
            return;
        }

        // Deduplicate by slug
        $unique = [];
        foreach ($items as $item) {
            if (empty($item['name'])) continue;
            $slug = $item['slug'] ?? Str::slug($item['name']);
            if (!isset($unique[$slug])) {
                $unique[$slug] = $item;
            }
        }

        foreach ($unique as $slug => $item) {
            // Always use keyword guesser — scraped gallery context is unreliable
            $category = $this->guessItemCategory($item['name'], null);

            Item::updateOrCreate(
                ['slug' => $slug],
                [
                    'name'      => $item['name'],
                    'slug'      => $slug,
                    'category'  => $category,
                    'icon'      => $item['icon'] ?? null,
                    'gold_cost' => 0,
                    'is_active' => true,
                    'stats'     => [],
                ]
            );
        }

        $this->command->info('  Seeded ' . count($unique) . ' items.');
    }

    private function seedHeroes(array $heroes): void
    {
        if (empty($heroes)) {
            $this->command->warn('  No hero data found, skipping.');
            return;
        }

        foreach ($heroes as $slug => $hero) {
            if (empty($hero['name'])) continue;

            $role = $this->normalizeRole($hero['role'] ?? 'Fighter');

            Hero::updateOrCreate(
                ['slug' => $slug],
                [
                    'name'       => $hero['name'],
                    'slug'       => $slug,
                    'role'       => $role,
                    'specialty'  => $this->getSpecialty($role),
                    'difficulty' => 'Medium',
                    'lore'       => $hero['lore'] ?: 'A powerful hero in Honor of Kings.',
                    'image'      => $hero['image'] ?? null,
                    'is_active'  => true,
                    // Base stats with sensible defaults by role
                    'base_hp'            => $this->getDefaultStat($role, 'hp'),
                    'base_mana'          => $this->getDefaultStat($role, 'mana'),
                    'base_attack'        => $this->getDefaultStat($role, 'attack'),
                    'base_defense'       => $this->getDefaultStat($role, 'defense'),
                    'base_magic_defense' => 50,
                    'base_attack_speed'  => $this->getDefaultStat($role, 'attack_speed'),
                    'base_move_speed'    => $this->getDefaultStat($role, 'move_speed'),
                ]
            );
        }

        $this->command->info('  Seeded ' . count($heroes) . ' heroes.');
    }

    /**
     * Guess item category from name keywords.
     */
    private function guessItemCategory(string $name, ?string $existing): string
    {
        // Trust the scraped category if it is a valid enum value
        if ($existing && in_array($existing, ['Attack', 'Defense', 'Magic', 'Movement', 'Jungling', 'Support'])) {
            return $existing;
        }

        $lower = strtolower($name);

        // Movement / Boots
        if (preg_match('/\b(boot|boots|treads|sandal|sandals|shoes|shoe|lightfoot|swiftfoot)\b/', $lower)) {
            return 'Movement';
        }
        // Defense
        if (preg_match('/\b(shield|armor|armour|plate|guardian|cape|cloak|mail|aegis|cuirass|bulwark|mantle|barrier|fortress|helm|ward|sanctuary|bastion)\b/', $lower)) {
            return 'Defense';
        }
        // Magic
        if (preg_match('/\b(scepter|wand|staff|tome|orb|grimoire|book|arcane|crystal|witch|rune|codex|scroll|mystic)\b/', $lower)) {
            return 'Magic';
        }
        // Jungling
        if (preg_match('/\b(jungle|rapacious|smite|stalker|tracker|predator)\b/', $lower)) {
            return 'Jungling';
        }
        // Support
        if (preg_match('/\b(devotion|relic|sanctum|benevolence)\b/', $lower)) {
            return 'Support';
        }

        return 'Attack';
    }

    /**
     * Normalize role from scraped text to valid enum.
     */
    private function normalizeRole(string $role): string
    {
        $map = [
            'tank'      => 'Tank',
            'fighter'   => 'Fighter',
            'assassin'  => 'Assassin',
            'mage'      => 'Mage',
            'marksman'  => 'Marksman',
            'support'   => 'Support',
        ];
        return $map[strtolower(trim($role))] ?? 'Fighter';
    }

    /**
     * Get a specialty label based on role.
     */
    private function getSpecialty(string $role): string
    {
        $specialties = [
            'Tank'      => 'Crowd Control',
            'Fighter'   => 'High Damage',
            'Assassin'  => 'High Burst',
            'Mage'      => 'Area Damage',
            'Marksman'  => 'Long Range',
            'Support'   => 'Healing & Shield',
        ];
        return $specialties[$role] ?? 'High Damage';
    }

    /**
     * Get default stats for a role.
     */
    private function getDefaultStat(string $role, string $stat): float|int
    {
        $defaults = [
            'Tank'     => ['hp' => 3900, 'mana' => 430, 'attack' => 165, 'defense' => 102, 'attack_speed' => 1.25, 'move_speed' => 375],
            'Fighter'  => ['hp' => 3350, 'mana' => 415, 'attack' => 185, 'defense' => 86,  'attack_speed' => 1.42, 'move_speed' => 385],
            'Assassin' => ['hp' => 2960, 'mana' => 440, 'attack' => 200, 'defense' => 72,  'attack_speed' => 1.57, 'move_speed' => 393],
            'Mage'     => ['hp' => 2760, 'mana' => 480, 'attack' => 167, 'defense' => 62,  'attack_speed' => 1.34, 'move_speed' => 360],
            'Marksman' => ['hp' => 2620, 'mana' => 415, 'attack' => 193, 'defense' => 56,  'attack_speed' => 1.65, 'move_speed' => 369],
            'Support'  => ['hp' => 2790, 'mana' => 518, 'attack' => 152, 'defense' => 64,  'attack_speed' => 1.24, 'move_speed' => 351],
        ];

        return $defaults[$role][$stat] ?? 3000;
    }
}
