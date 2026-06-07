<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Build;
use App\Models\Hero;
use App\Models\Item;
use App\Models\BattleSpell;
use App\Models\User;
use App\Models\Arcana;
use Illuminate\Support\Str;

class BuildSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $heroes = Hero::all();
        $items = Item::all();
        $battleSpells = BattleSpell::all();
        $users = User::all();
        $arcanas = Arcana::where('tier', '3')->get(); // Seed with Tier 3 arcanas

        if ($heroes->isEmpty() || $items->isEmpty() || $battleSpells->isEmpty() || $users->isEmpty() || $arcanas->isEmpty()) {
            return;
        }

        $buildTemplates = [
            [
                'title' => 'Unkillable Tank Build',
                'description' => 'Focuses on maximum HP, physical defense, and HP regeneration. Perfect for absorbing huge amounts of damage in team fights.',
                'playstyle' => 'AllAround',
                'difficulty' => 'Easy',
            ],
            [
                'title' => 'One-Shot Burst Assassin Build',
                'description' => 'Maximizes physical attack and armor penetration. High risk but extremely high reward, designed to take down marksmen instantly.',
                'playstyle' => 'Early',
                'difficulty' => 'Hard',
            ],
            [
                'title' => 'Late Game Marksman Carry',
                'description' => 'Prioritizes attack speed, critical rate, and physical lifesteal. Play safe early on and scale into a machine in the late game.',
                'playstyle' => 'Late',
                'difficulty' => 'Medium',
            ],
            [
                'title' => 'High CDR Magic Poke Setup',
                'description' => 'Maximizes cooldown reduction and magic penetration. Excellent for spamming skills from a safe distance.',
                'playstyle' => 'Mid',
                'difficulty' => 'Medium',
            ],
            [
                'title' => 'Sustain Fighter Build',
                'description' => 'Blends defense with lifesteal, allowing you to stay in the frontline and heal back up during continuous skirmishes.',
                'playstyle' => 'AllAround',
                'difficulty' => 'Medium',
            ],
            [
                'title' => 'Ultimate Utility Support',
                'description' => 'Offers protective aura defenses and active shields for teammates. Highly team-reliant but extremely impactful.',
                'playstyle' => 'AllAround',
                'difficulty' => 'Easy',
            ],
        ];

        // Status options
        $statuses = ['published', 'published', 'published', 'pending', 'draft', 'rejected'];

        for ($i = 0; $i < 30; $i++) {
            $hero = $heroes->random();
            $author = $users->random();
            $spell = $battleSpells->random();
            $template = $buildTemplates[$i % count($buildTemplates)];

            // Pick 6 random items matching hero role roughly
            $filteredItems = $items;
            if ($hero->role == 'Tank' || $hero->role == 'Support') {
                $filteredItems = $items->filter(fn($item) => in_array($item->category, ['Defense', 'Movement', 'Support']));
            } elseif ($hero->role == 'Mage') {
                $filteredItems = $items->filter(fn($item) => in_array($item->category, ['Magic', 'Movement']));
            } elseif ($hero->role == 'Assassin') {
                $filteredItems = $items->filter(fn($item) => in_array($item->category, ['Attack', 'Movement', 'Jungling']));
            } else {
                $filteredItems = $items->filter(fn($item) => in_array($item->category, ['Attack', 'Defense', 'Movement']));
            }

            if ($filteredItems->count() < 6) {
                $filteredItems = $items;
            }

            $selectedItemIds = $filteredItems->random(min(6, $filteredItems->count()))->pluck('id')->toArray();

            // Pick 3 random arcanas
            $selectedArcana1 = $arcanas->random();
            $selectedArcana2 = $arcanas->where('id', '!=', $selectedArcana1->id)->random();
            $selectedArcana3 = $arcanas->whereNotIn('id', [$selectedArcana1->id, $selectedArcana2->id])->random();

            $arcanaConfig = [
                'tier3' => [
                    ['arcana_id' => $selectedArcana1->id, 'count' => 10],
                    ['arcana_id' => $selectedArcana2->id, 'count' => 10],
                    ['arcana_id' => $selectedArcana3->id, 'count' => 10],
                ],
                'tier2' => [],
                'tier1' => [],
            ];

            // Skill order template
            $skills = ['S1', 'S2'];
            $skillOrder = [];
            for ($k = 1; $k <= 15; $k++) {
                if ($k % 4 == 0) {
                    $skillOrder[] = 'ULT';
                } else {
                    $skillOrder[] = $skills[array_rand($skills)];
                }
            }

            $title = "{$hero->name} - " . $template['title'] . " #" . ($i + 1);
            $status = $statuses[$i % count($statuses)];
            $views = rand(10, 500);
            $likes = rand(0, (int) ($views / 2));

            Build::create([
                'user_id' => $author->id,
                'hero_id' => $hero->id,
                'title' => $title,
                'slug' => Str::slug($title) . '-' . uniqid(),
                'description' => $template['description'],
                'playstyle' => $template['playstyle'],
                'difficulty' => $template['difficulty'],
                'battle_spell_id' => $spell->id,
                'arcana_config' => $arcanaConfig,
                'item_order' => $selectedItemIds,
                'skill_order' => $skillOrder,
                'status' => $status,
                'views_count' => $views,
                'likes_count' => $likes,
                'patch_version' => 'v1.0.0',
            ]);
        }
    }
}
