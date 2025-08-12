<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB; // to use query builder.

use Illuminate\Http\Request;

class Datacontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 
        $data=DB::table('users')->get(); //DB return object so ,$data is not array.
          //return   view('UserData',$data); //! Erorr: Undefined variable $data

           return  view('UserData',compact('data'));
          //? return   view('UserData',['data'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // 
        DB::table('users')->insert([
          
            'name'=>'Esraa',
            'email'=>'er@433.com',
            'password'=>'esraa2003'

        ]);
      
        return "Data inserted.";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        return "data is stored";
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        // $data =DB::table('users')->select('name','email')->get();
        //  return "Name and Emial Are selected";
         
        $data=DB::table('users')->where('salary','>','20000')->get();
            return view('edit',compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $data=DB::table('users')->where('id',$id)->update([ 
        'name'=>"sara",
        'email'=>'sr@614.com']);
        return redirect('users/index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
