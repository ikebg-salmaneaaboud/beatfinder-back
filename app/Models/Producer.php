<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\hasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producer extends Model
{
    use HasFactory;

    protected $fillable = [
        'ingresos', 'biografia'
    ];

    public function beats()
    {
        return $this->hasMany(Beat::class, 'producer_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'id'); 
    }
}
