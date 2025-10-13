<?php

namespace App\Models;

use App\Enums\Translation\SourceEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Translation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'source_text',
        'source_language',
        'target_language',
        'translated_text',
        'source',
        'is_approved',
        'usage_count',
        'last_used_at'
    ];

    protected function casts(): array
    {
        return [
            'source' => SourceEnum::class,
            'is_approved' => 'boolean'
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
