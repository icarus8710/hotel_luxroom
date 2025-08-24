<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = ['nombre', 'direccion', 'ciudad', 'estrellas'];

    public function habitaciones()
    {
        return $this->hasMany(Habitacion::class);
    }
    use HasFactory;
}
