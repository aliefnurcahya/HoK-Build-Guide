<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatchNoteChange extends Model
{
    use HasFactory;

    protected $fillable = [
        'patch_note_id',
        'changeable_type',
        'changeable_id',
        'change_type',
        'description',
    ];

    // Relationships
    public function patchNote()
    {
        return $this->belongsTo(PatchNote::class);
    }

    public function changeable()
    {
        return $this->morphTo();
    }
}
