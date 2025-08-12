<?php

namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
           public function create() {
          $new_cuts=new Customer();
          $new_cuts->cuts_name="ail";
          $new_cuts->custs_email='ail123@gaber.com';
          $new_cuts->gender='male';
          $new_cuts->password='2wedf4';

          $new_cuts->save();
          return "Data saved";
       }
}
