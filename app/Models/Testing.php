<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testing extends Model
{

    //fillable fro protecting.

    use HasFactory;

    protected $fillable = [
      
    'product_id',
    'testing_id', 
    'testing_code',
    'roll_number',
    'testing_type',
    'tested_by',
    'remarks',
    'result',
    'status',
];


    // Relationship
   // app/Models/Testing.php
public function product()
{
    return $this->belongsTo(\App\Models\Product::class);
}

    // Auto-generate testing_id before creating record
    protected static function booted()
    {
        static::creating(function ($testing) {
            $product = Product::find($testing->product_id);

            if ($product) {
                $productCode   = str_pad($product->product_code, 4, '0', STR_PAD_LEFT);
                $revision      = str_pad($product->revision, 2, '0', STR_PAD_LEFT);
                $testingCode   = str_pad($testing->testing_code, 3, '0', STR_PAD_LEFT);
                $rollNumber    = str_pad($testing->roll_number, 3, '0', STR_PAD_LEFT);

                $testing->testing_id = $productCode . $revision . $testingCode . $rollNumber;
            }
        });
    }
}

