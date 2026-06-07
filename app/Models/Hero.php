<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'role',
        'specialty',
        'difficulty',
        'lore',
        'image',
        'base_hp',
        'base_mana',
        'base_attack',
        'base_defense',
        'base_magic_defense',
        'base_attack_speed',
        'base_move_speed',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'base_attack_speed' => 'decimal:2',
    ];

    // Relationships
    public function builds()
    {
        return $this->hasMany(Build::class);
    }

    public function heroVotes()
    {
        return $this->hasMany(HeroVote::class);
    }

    public function tierListEntries()
    {
        return $this->hasMany(TierListEntry::class);
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('images/default-hero.png');
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }
        return asset('storage/heroes/' . $this->image);
    }

    public function getBaseStatsAttribute()
    {
        return [
            'hp' => $this->base_hp,
            'mana' => $this->base_mana,
            'attack' => $this->base_attack,
            'defense' => $this->base_defense,
            'magic_defense' => $this->base_magic_defense,
            'attack_speed' => $this->base_attack_speed,
            'move_speed' => $this->base_move_speed,
        ];
    }

    public function getCommunityTierVotesAttribute()
    {
        return $this->heroVotes()
            ->selectRaw('tier, COUNT(*) as count')
            ->groupBy('tier')
            ->pluck('count', 'tier')
            ->toArray();
    }
}
