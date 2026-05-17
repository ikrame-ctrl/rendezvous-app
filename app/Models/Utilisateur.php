<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable; // <-- AJOUTE CETTE LIGNE

class Utilisateur extends Authenticatable
{
    use Notifiable; // <-- GARDE ICI

protected $table = 'utilisateurs';
    protected $fillable = ['name', 'email', 'password', 'role'];
    public $timestamps = false;
}