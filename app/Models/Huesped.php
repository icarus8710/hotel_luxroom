<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Huesped extends Model
{
    protected $fillable = ['nombreCompleto', 'correo', 'direccion', 'telefono', 'password'];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    use HasFactory;
}
