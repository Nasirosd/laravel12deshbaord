<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'product_featured_photo',
        'category_id '


    ];
   // protected $table ='myproducts';
}
