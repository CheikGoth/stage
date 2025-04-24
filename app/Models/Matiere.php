<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $table = 'matieres';

    // Primary key (optional in this case, as Laravel assumes 'id' by default)
    protected $primaryKey = 'id';

    // Mass assignable fields
    protected $fillable = [
        'nom',
        'code',
        'credit',
        'semestre',
    ];
    public $timestamps = true;
}
