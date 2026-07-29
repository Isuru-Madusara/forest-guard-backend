<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ForestArea;

class ForestAreaController extends Controller
{
    public function index()
    {
        return response()->json(ForestArea::with(['assignedOfficer', 'assignedCompany'])->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'area_name' => 'required|string',
            'district' => 'nullable|string',
            'province' => 'nullable|string',
            'total_hectares' => 'nullable|numeric',
            'coordinates' => 'nullable|string',
            'assigned_officer_id' => 'nullable|exists:users,id',
            'assigned_company_id' => 'nullable|exists:companies,id',
        ]);

        $area = ForestArea::create($validated);
        return response()->json(['message' => 'Forest Area created successfully', 'area' => $area]);
    }

    public function update(Request $request, $id)
    {
        $area = ForestArea::findOrFail($id);

        $validated = $request->validate([
            'area_name' => 'required|string',
            'district' => 'nullable|string',
            'province' => 'nullable|string',
            'total_hectares' => 'nullable|numeric',
            'coordinates' => 'nullable|string',
            'assigned_officer_id' => 'nullable|exists:users,id',
            'assigned_company_id' => 'nullable|exists:companies,id',
        ]);

        $area->update($validated);
        return response()->json(['message' => 'Forest Area updated successfully', 'area' => $area]);
    }

    public function destroy($id) {
        ForestArea::destroy($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}