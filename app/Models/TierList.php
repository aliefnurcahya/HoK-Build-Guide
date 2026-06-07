<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TierList extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'patch_version',
        'created_by',
        'description',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tierListEntries()
    {
        return $this->hasMany(TierListEntry::class);
    }

    public function heroes()
    {
        return $this->belongsToMany(Hero::class, 'tier_list_entries')
                    ->withPivot('tier', 'notes', 'sort_order')
                    ->withTimestamps();
    }

    // Accessors
    public function getTiersAttribute()
    {
        $tiers = ['S' => [], 'A' => [], 'B' => [], 'C' => [], 'D' => []];
        
        $entries = $this->tierListEntries()
            ->with('hero')
            ->orderBy('sort_order')
            ->get();

        foreach ($entries as $entry) {
            $tiers[$entry->tier][] = $entry->hero;
        }

        return $tiers;
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
