<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function register(Request $request){
        return "the user email is ".$request->email;
    }
}
