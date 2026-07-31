<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Autor extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'nacionalidad', 'fecha_nacimiento'];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class);
    }
}
