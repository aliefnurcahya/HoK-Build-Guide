<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Build extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'hero_id',
        'title',
        'slug',
        'description',
        'playstyle',
        'difficulty',
        'battle_spell_id',
        'arcana_config',
        'item_order',
        'skill_order',
        'status',
        'views_count',
        'likes_count',
        'patch_version',
    ];

    protected $casts = [
        'arcana_config' => 'array',
        'item_order' => 'array',
        'skill_order' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hero()
    {
        return $this->belongsTo(Hero::class);
    }

    public function battleSpell()
    {
        return $this->belongsTo(BattleSpell::class);
    }

    public function buildLikes()
    {
        return $this->hasMany(BuildLike::class);
    }

    public function buildComments()
    {
        return $this->hasMany(BuildComment::class);
    }

    // Accessors & Methods
    public function isLikedBy($user)
    {
        if (!$user) return false;
        return $this->buildLikes()->where('user_id', $user->id)->exists();
    }

    public function getLikedByCurrentUserAttribute()
    {
        return $this->isLikedBy(auth()->user());
    }

    public function incrementViews()
    {
        $this->increment('views_count');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
