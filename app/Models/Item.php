<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'gold_cost',
        'icon',
        'stats',
        'passive_name',
        'passive_description',
        'active_description',
        'is_active',
    ];

    protected $casts = [
        'stats' => 'array',
        'is_active' => 'boolean',
    ];

    // Accessors
    public function getIconUrlAttribute()
    {
        if (!$this->icon) {
            return asset('images/default-item.png');
        }
        if (str_starts_with($this->icon, 'http://') || str_starts_with($this->icon, 'https://')) {
            return $this->icon;
        }
        return asset('storage/items/' . $this->icon);
    }
}
