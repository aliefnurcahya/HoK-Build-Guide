<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'build_id',
        'parent_id',
        'content',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function build()
    {
        return $this->belongsTo(Build::class);
    }

    public function parent()
    {
        return $this->belongsTo(BuildComment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(BuildComment::class, 'parent_id');
    }

    // Scopes
    public function scopeParent($query)
    {
        return $query->whereNull('parent_id');
    }
}
