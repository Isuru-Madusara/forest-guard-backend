<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CuttingRequest;

class CuttingRequestController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(CuttingRequest::with(['company', 'forestArea'])->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'forest_area_id' => 'required|exists:forest_areas,area_id',
            'requested_trees' => 'required|integer',
            'species_name' => 'nullable|string',
            'reason' => 'nullable|string',
            'planned_date' => 'nullable|date',
            'planned_time' => 'nullable|string',
        ]);

        $data = $request->all();
        if (!empty($data['planned_date'])) {
            $data['planned_date'] = \Carbon\Carbon::parse($data['planned_date'])->format('Y-m-d');
        }
        if (!empty($data['planned_time'])) {
            $data['planned_time'] = \Carbon\Carbon::parse($data['planned_time'])->format('H:i:s');
        }

        $req = CuttingRequest::create($data);
        return response()->json(['message' => 'Request created', 'cutting_request' => $req]);
    }

    public function update(Request $request, $id)
    {
        $req = CuttingRequest::findOrFail($id);
        
        $data = $request->all();
        if (!empty($data['planned_date'])) {
            $data['planned_date'] = \Carbon\Carbon::parse($data['planned_date'])->format('Y-m-d');
        }
        if (!empty($data['planned_time'])) {
            $data['planned_time'] = \Carbon\Carbon::parse($data['planned_time'])->format('H:i:s');
        }

        $req->update($data);
        return response()->json(['message' => 'Request updated', 'cutting_request' => $req]);
    }

    public function destroy($id)
    {
        CuttingRequest::destroy($id);
        return response()->json(['message' => 'Request deleted']);
    }

    public function accept(Request $request, $id) {
        $req = CuttingRequest::findOrFail($id);
        $req->update(['status' => 'approved', 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);
        return response()->json(['message' => 'Request approved']);
    }

    public function reject(Request $request, $id) {
        $req = CuttingRequest::findOrFail($id);
        $req->update(['status' => 'rejected', 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);
        return response()->json(['message' => 'Request rejected']);
    }
}
