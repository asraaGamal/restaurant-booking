<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class MenuController extends Controller
{
    
    //
  public function index()
{
    //Select all categories and all products and view home bage
    $categories = Category::with('products')->get();
    return view('index', compact('categories'));
}
}
