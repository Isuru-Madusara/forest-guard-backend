<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use App\Models\ForestArea;

class DashboardController extends Controller
{
    public function index(Request $request)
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
}
