<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchingPair extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'left_item',
        'right_item',
        'position',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
