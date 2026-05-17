<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Creneau extends Model
{
    protected $table = 'creneau'; // nom exact de ta table
    public $timestamps = false; // ta table n'a pas created_at et updated_at

    protected $fillable = [
        'date',      // <-- corrige ici si besoin
        'heure',
        'disponible',
        'administrateur_id'
    ];
}
