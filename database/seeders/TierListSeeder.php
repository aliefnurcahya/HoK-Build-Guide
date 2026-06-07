<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TierList;
use App\Models\TierListEntry;
use App\Models\Hero;
use App\Models\User;

class TierListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::first();
        }

        $heroes = Hero::all();
        if ($heroes->isEmpty()) {
            return;
        }

        $tierList = TierList::create([
            'title' => 'Official Community Meta Tier List S15',
            'patch_version' => 'v1.0.0',
            'created_by' => $admin->id,
            'description' => 'The ultimate tier list for Honor of Kings Season 15 meta. Curated by top players and editor analysis.',
            'is_published' => true,
        ]);

        $tiers = ['S', 'A', 'B', 'C', 'D'];
        $notes = [
            'S' => 'Extremely powerful pick. Top priority in pick/ban phase.',
            'A' => 'Strong meta pick. Highly reliable in all match situations.',
            'B' => 'Balanced choice. Good counter pick or pocket strategy.',
            'C' => 'Decent but requires specific team compositions to excel.',
            'D' => 'Below average in the current meta. Needs buffs.'
        ];

        foreach ($heroes as $index => $hero) {
            // Distribute heroes across tiers
            $tier = $tiers[$index % count($tiers)];
            TierListEntry::create([
                'tier_list_id' => $tierList->id,
                'hero_id' => $hero->id,
                'tier' => $tier,
                'notes' => $notes[$tier],
                'sort_order' => $index,
            ]);
        }
    }
}
