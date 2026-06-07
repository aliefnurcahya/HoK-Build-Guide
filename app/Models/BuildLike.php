<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'build_id',
    ];

    public $timestamps = false;
    protected $dates = ['created_at'];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function build()
    {
        return $this->belongsTo(Build::class);
    }
}
