<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use App\Models\ForestArea;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        return response()->json([
            'role' => 'admin',
            'message' => 'Welcome to the Admin Dashboard',
            'stats' => [
                'total_officers' => User::where('role', 'forest_officer')->count(),
                'total_companies' => Company::count(),
                'total_forest_areas' => ForestArea::count()
            ]
        ]);
    }

    // --- OFFICERS ---
    public function getOfficers(Request $request)
    {
        $query = User::where('role', 'forest_officer');
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }
        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    public function storeOfficer(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string',
            'password' => 'required|min:6'
        ]);

        $officer = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'forest_officer',
            'password' => Hash::make($request->password)
        ]);

        return response()->json(['message' => 'Officer created successfully', 'officer' => $officer]);
    }

    public function updateOfficer(Request $request, $id)
    {
        $officer = User::where('role', 'forest_officer')->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,'.$id,
            'phone' => 'required|string',
        ]);

        $data = $request->only('name', 'email', 'phone');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $officer->update($data);
        return response()->json(['message' => 'Officer updated successfully', 'officer' => $officer]);
    }

    public function deleteOfficer($id)
    {
        $officer = User::where('role', 'forest_officer')->findOrFail($id);
        $officer->delete();
        return response()->json(['message' => 'Officer deleted successfully']);
    }

    // --- COMPANIES ---
    public function getCompanies(Request $request)
    {
        $query = Company::with('user');
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }
        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    public function getCompanyDetails($id)
    {
        $company = Company::with(['user', 'cuttingRequests.forestArea', 'replantationRecords.forestArea', 'violations'])->findOrFail($id);
        
        // Also fetch any forest areas assigned specifically to this company through cutting requests
        // Wait, cuttingRequests already have forestArea. We can extract unique forest areas for the map.

        return response()->json($company);
    }

    // --- FOREST AREAS ---
    public function getForestAreas()
    {
        return response()->json(ForestArea::with(['assignedOfficer'])->orderBy('created_at', 'desc')->get());
    }

    public function storeForestArea(Request $request)
    {
        $request->validate([
            'area_name' => 'required|string',
            'district' => 'required|string',
            'province' => 'required|string',
            'total_hectares' => 'required|numeric',
            'coordinates' => 'nullable|string',
            'assigned_officer_id' => 'nullable|exists:users,id',
        ]);

        $area = ForestArea::create([
            'area_name' => $request->area_name,
            'district' => $request->district,
            'province' => $request->province,
            'total_hectares' => $request->total_hectares,
            'coordinates' => $request->coordinates, // Assumes JSON string from frontend map drawing
            'assigned_officer_id' => $request->assigned_officer_id,
            'status' => 'active'
        ]);
        return response()->json(['message' => 'Forest Area created successfully', 'area' => $area]);
    }
}
