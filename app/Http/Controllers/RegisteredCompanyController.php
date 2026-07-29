<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisteredCompanyController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string',
            'company_name' => 'required|string',
            'registration_number' => 'required|string|unique:companies,registration_number',
            'address' => 'required|string',
            'map_coordinates' => 'nullable|string'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'company',
            'phone' => $request->phone
        ]);

        $company = Company::create([
            'user_id' => $user->id,
            'company_name' => $request->company_name,
            'registration_number' => $request->registration_number,
            'address' => $request->address,
            'contact_person' => $request->name,
            'contact_phone' => $request->phone,
            'approval_status' => 'pending',
            // Ideally map_coordinates would be saved in a specific field, we can put it in address or add a column if needed
        ]);

        return response()->json(['message' => 'Company registered successfully. Pending approval.', 'user' => $user]);
    }
}
