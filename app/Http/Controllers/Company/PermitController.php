<?php
namespace App\Http\Controllers\Company;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;

class PermitController extends Controller
{
    public function index(Request $request)
    {
        $company = Company::with(['assignedOfficer', 'forestAreas'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($company->approval_status !== 'approved') {
            return response()->json([
                'permitted' => false,
                'approval_status' => $company->approval_status,
                'message' => 'Your company registration is not yet approved. Permits are issued only to approved companies.',
            ]);
        }

        return response()->json([
            'permitted' => true,
            'company' => $company,
        ]);
    }
}