<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


//fillable fro protecting.


class Remark extends Model
{
   protected $fillable = ['testing_id', 'product_id', 'type', 'status', 'tested_by', 'result'];
    public function testing()
    {
        return $this->belongsTo(Testing::class, 'testing_id', 'testing_id');
    }
}
