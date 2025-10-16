<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pieza extends Model
{
    /** @use HasFactory<\Database\Factories\PiezaFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'bloque_id',
        'user_id',
        'peso_teorico',
        'peso_real',
        'estado',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'peso_teorico' => 'double',
        'peso_real' => 'double',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the bloque that owns the pieza.
     */
    public function bloque(): BelongsTo
    {
        return $this->belongsTo(Bloque::class);
    }

    /**
     * Get the user that owns the pieza.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
