<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resume extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'original_filename',
        'file_path',
        'extracted_text',
        'ai_analysis',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ai_analysis' => 'array', // Automatically convert JSON to/from array
        ];
    }

    /**
     * Get the user that owns this resume.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
