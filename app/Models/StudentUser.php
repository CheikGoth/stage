<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student_users extends Model
{
  protected $table="students_users";
  protected  $fillable=[
    "student_id",
    "user_id"
  ];
}
