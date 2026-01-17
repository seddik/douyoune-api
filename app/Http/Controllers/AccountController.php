<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
 
use DB;

class AccountController extends Controller
{
    private function generateLegacyCode(){
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
       
        do{
            $code = substr(str_shuffle($chars), 0, 4) . '-' . substr(str_shuffle($chars), 0, 4) . '-' . substr(str_shuffle($chars), 0, 4);
        }
        while(User::where('lcode',$code)->exists());

        return $code;
    }



    
    public function register(Request $request){



        $validator = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

    
       if($validator->fails())
           return response()->json([
               'success' => false,
               'message' => $errorMessage = $validator->errors()->first()
           ]);
    
    
    
       $user = new User();
       $user->name = $request->name;
       $user->email = $request->email;
       $user->password = Hash::make($request->password);
       $user->save();


       return response()->json([
           'success' => true,
           'message' => 'account created successfully'
       ]);
    
    
    }





    public function login(Request $request){
        

        $validator = Validator::make($request->all(),[
            'email' => 'required|string|email|max:255',
            'password' => 'required',
        ]);


        if($validator->fails())
            return response()->json([
                'success' => false,
                'message' => $errorMessage = $validator->errors()->first()
            ]);


        $user = User::where('email',$request->email)->first();

        if(!Hash::check($request->password,$user->password))
        {            
            return response()->json([
                'success' => false,
                'message' => 'The password you entred is incorrect'
                
            ]);

        }

        if(is_null($user->lcode)){
            $user->lcode = $this->generatelegacyCode();
            $user->save();
        }
        
        $t = $user->createToken($user->email);
            

        return response()->json([
            'success' => true,
            'message' => 'login succseed',
            'token' => $t->plainTextToken,
            'lcode' => $user->lcode
        ]);
    }

    public function logout(Request $request){

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'logout succseed'
        ]);
    }



}