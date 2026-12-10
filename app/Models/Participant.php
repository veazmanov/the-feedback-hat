<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participant extends Model
{
    protected $fillable = ['name', 'email'];

    public function feedbackSession(): BelongsTo
    {
        return $this->belongsTo(FeedbackSession::class);
    }
}
