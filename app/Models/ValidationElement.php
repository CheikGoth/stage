<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValidationElement extends Model
{
    protected $fillable = ['module_id', 'student_id', 'matiere_id', 'moyenne_matiere'];
}
