<?php
namespace App\Http\Controllers\Officer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CuttingRequest;

class CuttingRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = CuttingRequest::with(['company', 'forestArea']);
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('company', function($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%");
            });
        }
        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    public function show($id)
    {
        return response()->json(CuttingRequest::with(['company', 'forestArea'])->findOrFail($id));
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
    
    public function destroy($id) {
        CuttingRequest::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
    
    public function cuttingDoneReport($id) {
        $req = CuttingRequest::findOrFail($id);
        $req->update(['status' => 'completed']);
        return response()->json(['message' => 'Cutting Done Report generated and marked completed', 'request_id' => $id]);
    }
}
