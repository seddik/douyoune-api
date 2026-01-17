<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Validator;
use DB;

class MainController extends Controller
{
    public function debts_list(){


        $data = DB::table('debt')->where('user_id', Auth::user()->id)->get();

        return response()->json($data);

    }


    public function debts_add(Request $request){

         
         $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'notes' => 'string|max:255',
        ]);

        if($validator->fails())
            return response()->json([
                'success' => false,
                'message' => $errorMessage = $validator->errors()->first()
            ]);

        
          
        $data = ['name' => $request->name, 'amount' => $request->amount, 'notes' => $request->notes, 'user_id' => Auth::user()->id];    
        DB::table('debt')->insert($data);

        return response()->json([
            'success' => true,
            'message' => 'Debt added successfully'
        ]);

    }


        public function debts_guest(Request $request){

        $validator = Validator::make($request->all(),[
            'Gcode' => 'required|string|max:255',
        ]);

        if($validator->fails())
            return response()->json([
                'success' => false,
                'message' => $errorMessage = $validator->errors()->first()
            ]);

        $user = User::where('lcode', $request->Gcode)->first();

        if(is_null($user))
            return response()->json([
                'success' => false,
                'message' => 'The code entred is incorrect'
            ]);

        $debts = DB::table('debt')->where('user_id', $user->id)->get();

        return response()->json([
            'success' => true,
             'user_id' => $user->id,
            'debts_list' => $debts
        ]);
    } 
}
