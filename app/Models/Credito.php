<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class Credito extends Model
{
    use hasFactory, Notifiable;

    protected $table = 'creditos';

    protected $fillable = [
        'cedula',
        'nombres',
        'apellidos',
        'plazo',
        'tasaInteres',
        'valorCredito',
        'cuota'
    ];

    // casts
    protected $casts = [
        'plazo' => 'integer',
        'tasaInteres' => 'decimal:2',
        'valorCredito' => 'decimal:2',
        'cuota' => 'decimal:2',
    ];
}
