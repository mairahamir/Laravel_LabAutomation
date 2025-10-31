<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
//fillable fro protecting.


    use HasFactory;

    protected $fillable = [
        'product_id',
        'product_code',
        'product_type',
        'revision',
        'description',
    ];

    /**
     * Relation with Testings (One product → Many testings)
     */
    public function testings()
    {
        return $this->hasMany(\App\Models\Testing::class);
    }
}
