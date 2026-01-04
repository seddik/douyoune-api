<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;

class MainController extends Controller
{
    public function debts_list(){
        $name = Auth::user()->name;
        return response()->json(['welcome' => $name]);
    }
}
