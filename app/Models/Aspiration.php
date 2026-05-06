<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aspiration extends Model
{
    protected $fillable = ['user_id', 'subjek', 'pesan'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}