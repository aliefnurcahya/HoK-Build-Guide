<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TierListEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'tier_list_id',
        'hero_id',
        'tier',
        'notes',
        'sort_order',
    ];

    // Relationships
    public function tierList()
    {
        return $this->belongsTo(TierList::class);
    }

    public function hero()
    {
        return $this->belongsTo(Hero::class);
    }
}
