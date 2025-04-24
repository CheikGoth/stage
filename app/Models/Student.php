<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';

    // Primary key
    protected $primaryKey = 'id';

    // Mass assignable fields
    protected $fillable = [
        'matricule',
        'email',
        'nom',
        'prenom',
        'filiere',
        'niveaux',
    ];
}
