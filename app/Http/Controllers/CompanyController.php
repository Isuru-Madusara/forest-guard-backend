<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function dashboard(Request $request)
    {
        return response()->json([
            'role' => 'company',
            'message' => 'Welcome to the Company Dashboard',
        ]);
    }
}
