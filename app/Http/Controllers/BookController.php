<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Show book bage with get method.
    public function show()
    {
        return view('book');
    }
    
     //Function open connection and insert data in table user 
      function InsertData(Request $request) 
      {  
         //Open connection with Mysql
         $host="localhost";
         $user='root';
         $pw='';
        $connection =mysqli_connect($host,$user,$pw);
        //Select DataBase called restaurant.

        mysqli_select_db($connection,"restaurant");

        if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['book']) )
      {
         $name=$_POST['name']; // name of field name
         $email=$_POST['email']; // name of field email
         $number=$_POST['number'];  // name of field number phone
         $num_person=$_POST['num_person']; // name of filed number of person
         $date=$_POST['date_food'];   // name of field date 
        // Insert data in table user
     $insertData="INSERT INTO users(full_name,email,phone_number,num_person,appointment)
         VALUES 
     ('$name','$email','$number','$num_person','$date')";
     //Run query $insertData
      mysqli_query($connection,$insertData);
       return redirect('book');
        }
    }

      public function index()
    {
     //Select all categories and all products and view menu bage
      $categories = Category::with('products')->get();
      return view('menu', compact('categories'));
    }
    }




