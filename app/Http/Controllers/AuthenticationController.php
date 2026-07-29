<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthenticationController extends Controller
{
    public function register(Request $request)
    {
        $user = new User();

        $user->name = $request->name;
        $user->email = $request->email;

        $user->password = Hash::make($request->password);

        $user->save();

        return response()->json([
            'message' => 'User Registered Successfully'
        ]);
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if(!$user){
            return response()->json([
                'message' => 'Email not found'
            ]);
        }

        if(Hash::check($request->password, $user->password)){

            return response()->json([
                'message' => 'Login Success'
            ]);
        }

        return response()->json([
            'message' => 'Wrong Password'
        ]);
    }
}