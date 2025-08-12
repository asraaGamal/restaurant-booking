<?php

namespace App\Http\Controllers;
use  App\Models\Post;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users=Post::all(); //get all data
     return view('all_users',compact('users'));
       
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("insert");
        //? return view('posts.insert');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $new_user= new Post();
        $new_user->user_name=$request->u_name;
        $new_user->user_email=$request->email;
        $new_user->password=$request->pwd;
        $new_user ->save();
        return "data inserted";
    }
    /**
     * Display the specified resource.
     */
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users=Post::find($id);
        return view('update',compact('users'));  
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
           $new_user= Post::find($id);
        $new_user->user_name=$request->u_name;
        $new_user->user_email=$request->email;
        $new_user->password=$request->pwd;
        $new_user ->save();
        return redirect('/posts'); 
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $new_user= Post::find($id);
        $new_user->delete();
        return redirect('/posts');
    }
}
