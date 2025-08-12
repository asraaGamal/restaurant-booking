<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Datacontroller;
use App\Http\Controllers\Customercontroller;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\postController;
use App\Http\Controllers\ShowProfile;
 use App\Http\Controllers\BookController;

// Route::get('/', function () {
//     return view('welcome');
// });

//User Controllers
// Route::get('/home' ,[UserController::class,'sayWelcome']);

//show home.blade.php
// Route::get('/home/bage',function()
// {
//     return view("home");
// });
// //show regestration.blade.php
// Route::get('/regestration/bage',function()
// {
//     return view('regestration');
// })->name('/fristBage');// elius name to short route(request)

// Route::get('/user/{name}',function($name)
// {
//     return 'user '.$name;
// })->where('name','[A-Za-z0-9]+'); //regulir expression on name.
// //?================== Route Redirect =============
//   Route::redirect('/here','/there');

//    Route::get('/there',function()
//   {
//     return "Welcome agian!...";
//   });

// //?================== view =============
//                                     //    ==> data will send Esraa file
// Route::view('/welcome', 'Esraa',['name' => 'Aboubaker']); 
//                         //   |
//                        //   => Esraa is fileName to show (file html)                    
// // $data=['name' => 'ail'];
// // Route::view('/welcome', 'Esraa',$data);

//  //return view( '/welcome','Esraa')->with('name','Ahmed');

 
//  //?================== fallback =============
// //  Route::fallback(function()
// //  {
// //      return redirect('/welcome');
// //     // لو حصل والمستخدم دخل Route  مش موجودة وقتها هيتنقل الى صفحة ال fallback
// //  });
//  //=====================================

// //  Route::get('/esraa/first',[ShowProfile::class,'__invoke']);
//                               // or 
// //  Route::get('/esraa/first',ShowProfile::class);
//  // مش محتاجة احدد الميثود لانها مش عندها غير ميثود واحده
//  Route::get('/users/create',[Datacontroller::class,'create']);
//  Route::get('/users/index',[Datacontroller::class,'index']);
//  Route::get('/users/{id}/edit',[Datacontroller::class,'edit']);
//  Route::get('/users/show',[Datacontroller::class,'show']);


//  // customer controller

//    Route::get('/customer/create',[CustomerController::class,'create']);



//  // user controller
 
// //  Route::get('/posts/create',[UserController::class,'create']);
// //  Route::get('/posts',[UserController::class,'store']);




//  Route::resource('/posts',UserController::class);


// //Post controller 

//  Route::get('/comment/insert',[PostController::class,'insert_comment']);
//  Route::get('/post/insert',[PostController::class,'insert_post']);
//  Route::get('/comment/index',[PostController::class,'index_comment']);
//  Route::get('/admin/book',function()
// {
//      return view('book');
// })->name('book');

//  Route::get('/admin/menu',function()
// {
//      return view('menu');
// })->name('menu');
//  Route::get('/admin/home',function()
// {
//      return view('index');
// })->name('home');
//  Route::get('/admin/about',function()
// {
//      return view('about');
// })->name('about');

//=====================================
// web.php
Route::get('/home', function () {
    return view('index');
})->name('home');

Route::get('/menu', function () {
    return view('menu');
})->name('menu');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/book', function () {
    return view('book');
})->name('book');


//? BookController 
Route::get('/book', [BookController::class, 'show']); 
Route::post('/book', [BookController::class, 'InsertData'])->name('book'); 
Route::get('/menu', [BookController::class, 'index'])->name('menu');
Route::get('/home', [MenuController::class, 'index'])->name('home');



















 