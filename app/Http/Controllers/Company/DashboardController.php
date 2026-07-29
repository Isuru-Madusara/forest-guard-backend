<?php
namespace App\Http\Controllers\Company;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CuttingRequest;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'role' => 'company',
            'message' => 'Company Dashboard',
            'stats' => []
        ]);
    }
}
