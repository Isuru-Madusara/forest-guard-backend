<?php
namespace App\Http\Controllers\Officer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TimberSale;

class TimberSaleController extends Controller
{
    public function index(Request $request)
    {
        $query = TimberSale::with(['company', 'cuttingRequest']);
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('company', function($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%");
            });
        }
        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    public function destroy($id)
    {
        TimberSale::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }

    public function generateReport($id)
    {
        $sale = TimberSale::with(['company', 'cuttingRequest'])->findOrFail($id);
        return response()->json(['sale' => $sale]);
    }
}