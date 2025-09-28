<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Beat extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'cover', 'genre', 'bpm', 'key', 
        'mp3_file', 'wav_file', 'producer_id', 'status'
    ];

    public function producer()
    {
        return $this->belongsTo(Producer::class, 'producer_id', 'id');
    }
}

