<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ForestOfficerController extends Controller
{
    public function index(Request $request)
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

    public function store(Request $request)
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

    public function update(Request $request, $id)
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

    public function destroy($id)
    {
        $officer = User::where('role', 'forest_officer')->findOrFail($id);
        $officer->delete();
        return response()->json(['message' => 'Officer deleted successfully']);
    }
}
