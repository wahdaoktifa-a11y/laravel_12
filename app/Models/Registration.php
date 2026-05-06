<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = ['user_id', 'nim', 'jurusan', 'angkatan', 'alasan_bergabung'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}