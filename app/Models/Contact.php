<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//fillable fro protecting.

class Contact extends Model
{
      protected $fillable = ['name', 'email', 'message'];
}
