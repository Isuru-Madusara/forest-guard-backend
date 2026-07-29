<?php
namespace App\Http\Controllers\Officer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CuttingRequest;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'role' => 'forest_officer',
            'message' => 'Officer Dashboard',
            'stats' => [
                'pending_requests' => CuttingRequest::where('status', 'pending')->count(),
            ]
        ]);
    }
}
