<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{

    use HasFactory;

    protected $fillable = [
        'deck_id',
        'front',
        'back',
        'reading',
        'interval',
        'repetition',
        'ease_factor',
        'next_review_at'
    ];

    // Cast 'next_review_at' to a Carbon date object automatically
    protected $casts = [
        'next_review_at' => 'datetime',
    ];

    public function deck()
    {
        return $this->belongsTo(Deck::class);
    }
}
