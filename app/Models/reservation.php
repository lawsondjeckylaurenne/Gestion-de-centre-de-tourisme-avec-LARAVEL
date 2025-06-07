<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class reservation extends Model
{
    protected $table = 'reservation';
    protected $primaryKey = 'id_reservation';
    use HasFactory;

    protected $fillable = [
         // Ajoutez d'autres attributs selon votre modèle
        'nom',
        'email',
        'depart',
        'destination' ,
        'numero' ,
        'options',
        'prix',
    ];
}
