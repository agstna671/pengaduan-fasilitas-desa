<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentationItem extends Model
{
    protected $fillable = [
        'title',
        'description',
        'hamlet_id',
        'photo_path',
        'completed_at',
        'is_published',
    ];

    protected $casts = [
        'completed_at' => 'date',
        'is_published' => 'boolean',
    ];

    public function hamlet(): BelongsTo
    {
        return $this->belongsTo(Hamlet::class);
    }
}