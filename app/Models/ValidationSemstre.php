<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValidationSemstre extends Model
{
    protected $fillable =['student_id','moyenne_module','semestre','moyenne_semestre'];
}
