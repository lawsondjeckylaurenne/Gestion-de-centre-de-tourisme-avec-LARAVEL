<?php

namespace App\Models;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
class Admin extends Authenticatable

{
    use Notifiable;
    use HasFactory;
    protected $table = 'administrateur';

    protected $fillable = [
        'nom', 'email', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}
