<?php

namespace App\Models;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\MenuController;

class Category extends Model
{
    //catch categories table
    protected $table="categories";

    public function products()
    {
      return   $this->hasMany(Product::class);
    }
}
