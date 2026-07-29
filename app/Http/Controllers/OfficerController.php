<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OfficerController extends Controller
{
    public function dashboard(Request $request)
    {
        return response()->json([
            'role' => 'forest_officer',
            'message' => 'Welcome to the Officer Dashboard',
        ]);
    }
}
