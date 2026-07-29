<?php
namespace App\Http\Controllers\Company;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CuttingRequest;

class CuttingRequestController extends Controller
{
    public function index(Request $request)
    {
        $companyId = $request->user()->company->id;
        return response()->json(CuttingRequest::with('forestArea')->where('company_id', $companyId)->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'forest_area_id' => 'required|exists:forest_areas,area_id',
            'requested_trees' => 'required|integer|min:1',
            'species_name' => 'nullable|string',
            'reason' => 'nullable|string',
            'planned_date' => 'required|date',
            'planned_time' => 'required',
        ]);

        $data = $request->all();
        $data['company_id'] = $request->user()->company->id;
        
        // Parse standard formats for the database
        if (!empty($data['planned_date'])) {
            $data['planned_date'] = \Carbon\Carbon::parse($data['planned_date'])->format('Y-m-d');
        }
        if (!empty($data['planned_time'])) {
            $data['planned_time'] = \Carbon\Carbon::parse($data['planned_time'])->format('H:i:s');
        }

        $req = CuttingRequest::create($data);
        return response()->json(['message' => 'Created', 'request' => $req]);
    }

    public function update(Request $request, $id)
    {
        $companyId = $request->user()->company->id;
        $req = CuttingRequest::where('company_id', $companyId)->where('status', 'pending')->findOrFail($id);
        
        $request->validate([
            'forest_area_id' => 'required|exists:forest_areas,area_id',
            'requested_trees' => 'required|integer|min:1',
            'planned_date' => 'required|date',
            'planned_time' => 'required',
        ]);

        $data = $request->except('company_id');
        
        // Parse standard formats for the database
        if (!empty($data['planned_date'])) {
            $data['planned_date'] = \Carbon\Carbon::parse($data['planned_date'])->format('Y-m-d');
        }
        if (!empty($data['planned_time'])) {
            $data['planned_time'] = \Carbon\Carbon::parse($data['planned_time'])->format('H:i:s');
        }

        $req->update($data);
        return response()->json(['message' => 'Updated']);
    }

    public function destroy(Request $request, $id)
    {
        $companyId = $request->user()->company->id;
        $req = CuttingRequest::where('company_id', $companyId)->where('status', 'pending')->findOrFail($id);
        $req->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
