<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::with(['user', 'forestAreas']);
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

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string',
            'registration_number' => 'required|string|unique:companies,registration_number',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'address' => 'required|string',
            'contact_person' => 'required|string',
            'contact_phone' => 'required|string',
            'coordinates' => 'nullable|string',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->contact_person,
            'email' => $request->email,
            'phone' => $request->contact_phone,
            'role' => 'company',
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        $company = Company::create([
            'user_id' => $user->id,
            'company_name' => $request->company_name,
            'registration_number' => $request->registration_number,
            'address' => $request->address,
            'contact_person' => $request->contact_person,
            'contact_phone' => $request->contact_phone,
            'coordinates' => $request->coordinates,
            'approval_status' => 'pending',
        ]);

        return response()->json(['message' => 'Company created successfully', 'company' => $company]);
    }

    public function update(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        
        $request->validate([
            'company_name' => 'required|string',
            'registration_number' => 'required|string|unique:companies,registration_number,'.$id,
            'address' => 'required|string',
            'contact_person' => 'required|string',
            'contact_phone' => 'required|string',
            'coordinates' => 'nullable|string',
        ]);

        $company->update($request->only([
            'company_name', 'registration_number', 'address', 'contact_person', 'contact_phone', 'coordinates'
        ]));
        
        if ($company->user) {
            $company->user->update([
                'name' => $request->contact_person,
                'phone' => $request->contact_phone,
            ]);
        }

        return response()->json(['message' => 'Company updated successfully', 'company' => $company]);
    }

    public function destroy($id)
    {
        $company = Company::findOrFail($id);
        if ($company->user) {
            $company->user->delete();
        }
        $company->delete();
        return response()->json(['message' => 'Company deleted successfully']);
    }

    public function assignOfficer(Request $request, $id)
    {
        $request->validate(['assigned_officer_id' => 'required|exists:users,id']);
        $company = Company::findOrFail($id);
        $company->update(['assigned_officer_id' => $request->assigned_officer_id]);
        return response()->json(['message' => 'Officer assigned successfully']);
    }

    public function show($id)
    {
        $company = Company::with(['user', 'cuttingRequests.forestArea', 'replantationRecords.forestArea', 'violations', 'assignedOfficer', 'forestAreas'])->findOrFail($id);
        return response()->json($company);
    }
    
    public function approve(Request $request, $id) {
        $company = Company::findOrFail($id);
        $company->update(['approval_status' => 'approved', 'approved_by' => $request->user()->id, 'approved_at' => now()]);
        return response()->json(['message' => 'Company approved successfully']);
    }
    
    public function downloadPermit($id) {
        return response()->json(['message' => 'Permit data for frontend generation', 'company_id' => $id]);
    }
}
