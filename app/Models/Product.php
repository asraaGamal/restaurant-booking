<?php

namespace App\Models;
use App\Models\category;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\MenuController;

class Product extends Model
{
    //catch products table
    protected $table="products";
    
    public function category()
    {
     return  $this->belongsTo(Category::class);
    }
}
