<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arcana extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'tier',
        'icon',
        'stat_bonuses',
        'gold_per_piece',
        'max_stack',
        'description',
    ];

    protected $casts = [
        'stat_bonuses' => 'array',
    ];

    // Accessors
    public function getIconUrlAttribute()
    {
        if (!$this->icon) {
            return asset('images/default-arcana.png');
        }
        if (str_starts_with($this->icon, 'http://') || str_starts_with($this->icon, 'https://')) {
            return $this->icon;
        }
        return asset('storage/arcanas/' . $this->icon);
    }

    public function getTotalCostAttribute()
    {
        return $this->gold_per_piece * $this->max_stack;
    }
}
