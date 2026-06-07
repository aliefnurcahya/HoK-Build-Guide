<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BattleSpell extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'description',
        'cooldown',
    ];

    // Relationships
    public function builds()
    {
        return $this->hasMany(Build::class);
    }

    // Accessors
    public function getIconUrlAttribute()
    {
        if (!$this->icon) {
            return asset('images/default-spell.png');
        }
        if (str_starts_with($this->icon, 'http://') || str_starts_with($this->icon, 'https://')) {
            return $this->icon;
        }
        return asset('storage/battle-spells/' . $this->icon);
    }
}
