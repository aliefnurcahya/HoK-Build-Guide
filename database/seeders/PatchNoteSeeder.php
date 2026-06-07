<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PatchNote;
use App\Models\PatchNoteChange;
use App\Models\Hero;
use App\Models\Item;
use App\Models\User;

class PatchNoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $editor = User::where('role', 'editor')->first();
        if (!$editor) {
            $editor = User::first();
        }

        $heroes = Hero::all();
        $items = Item::all();

        if ($heroes->isEmpty() || $items->isEmpty()) {
            return;
        }

        // Patch 1
        $patch1 = PatchNote::create([
            'patch_version' => 'v1.0.0',
            'title' => 'Global Launch Balance Update',
            'content' => 'Welcome to the global launch of Honor of Kings! In this major update, we focus on balancing base stats for tank and assassin roles to ensure stable battlefield progression.',
            'released_at' => '2026-05-01',
            'created_by' => $editor->id,
        ]);

        // Changes for Patch 1
        PatchNoteChange::create([
            'patch_note_id' => $patch1->id,
            'changeable_type' => 'hero',
            'changeable_id' => $heroes->firstWhere('name', 'Arthur')->id ?? $heroes->first()->id,
            'change_type' => 'buff',
            'description' => 'Increased base HP from 3450 to 3622 to boost early lane survival rates.',
        ]);

        PatchNoteChange::create([
            'patch_note_id' => $patch1->id,
            'changeable_type' => 'hero',
            'changeable_id' => $heroes->firstWhere('name', 'Kriknak')->id ?? $heroes->first()->id,
            'change_type' => 'nerf',
            'description' => 'Reduced base physical attack slightly to control jungle clear speed.',
        ]);

        // Patch 2
        $patch2 = PatchNote::create([
            'patch_version' => 'v1.0.1',
            'title' => 'Mid-Season Adjustments and Speed Changes',
            'content' => 'Following players feedback on mobility, we have modified move speeds and item details. Marksman scaling has been slightly adjusted.',
            'released_at' => '2026-05-15',
            'created_by' => $editor->id,
        ]);

        PatchNoteChange::create([
            'patch_note_id' => $patch2->id,
            'changeable_type' => 'item',
            'changeable_id' => $items->firstWhere('name', 'Succubus Cloak')->id ?? $items->first()->id,
            'change_type' => 'nerf',
            'description' => 'Succubus Cloak: Decreased magic defense stats from 240 to 200, making it easier for magic-based heroes to poke late-game structures.',
        ]);

        PatchNoteChange::create([
            'patch_note_id' => $patch2->id,
            'changeable_type' => 'hero',
            'changeable_id' => $heroes->firstWhere('name', 'Violet')->id ?? $heroes->first()->id,
            'change_type' => 'rework',
            'description' => 'Violet: Reload timing reworked. Skill 1 roll distance slightly adjusted, cooldowns are now fixed to encourage mobile shooting.',
        ]);

        // Patch 3
        $patch3 = PatchNote::create([
            'patch_version' => 'v1.0.2',
            'title' => 'Defense Item Balance and Support Adjustments',
            'content' => 'This patch contains updates focused on support items to make team fights more interactive and rewards utility-based team play.',
            'released_at' => '2026-06-01',
            'created_by' => $editor->id,
        ]);

        PatchNoteChange::create([
            'patch_note_id' => $patch3->id,
            'changeable_type' => 'item',
            'changeable_id' => $items->firstWhere('name', 'Guardian')->id ?? $items->first()->id,
            'change_type' => 'buff',
            'description' => 'Guardian: Cost reduced by 100 gold to make it a more accessible choice for supporting roles.',
        ]);

        PatchNoteChange::create([
            'patch_note_id' => $patch3->id,
            'changeable_type' => 'hero',
            'changeable_id' => $heroes->firstWhere('name', 'Alice')->id ?? $heroes->first()->id,
            'change_type' => 'buff',
            'description' => 'Alice: Increased base shield capacity. Cooldown of ultimate skill decreased at early levels.',
        ]);
    }
}
