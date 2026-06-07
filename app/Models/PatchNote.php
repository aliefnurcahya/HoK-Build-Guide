<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatchNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'patch_version',
        'title',
        'content',
        'released_at',
        'created_by',
    ];

    protected $casts = [
        'released_at' => 'date',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function patchNoteChanges()
    {
        return $this->hasMany(PatchNoteChange::class);
    }

    // Scopes
    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('released_at', 'desc')->limit($limit);
    }
}
