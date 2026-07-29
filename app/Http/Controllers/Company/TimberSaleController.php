<?php
namespace App\Http\Controllers\Company;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TimberSale;

class TimberSaleController extends Controller
{
    public function index(Request $request)
    {
        $companyId = $request->user()->company->id;
        return response()->json(TimberSale::with(['cuttingRequest'])->where('company_id', $companyId)->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'request_id' => 'nullable|exists:cutting_requests,request_id',
            'buyer_name' => 'required|string|max:200',
            'buyer_contact' => 'nullable|string|max:100',
            'quantity_cubic_m' => 'required|numeric|min:0',
            'species_name' => 'nullable|string|max:200',
            'unit_price' => 'nullable|numeric|min:0',
            'total_amount' => 'nullable|numeric|min:0',
            'sale_date' => 'required|date',
            'invoice_number' => 'nullable|string|max:100|unique:timber_sales,invoice_number',
        ]);
        $data['company_id'] = $request->user()->company->id;
        $sale = TimberSale::create($data);
        return response()->json(['message' => 'Sale recorded', 'sale' => $sale]);
    }

    public function update(Request $request, $id)
    {
        $companyId = $request->user()->company->id;
        $sale = TimberSale::where('company_id', $companyId)->findOrFail($id);

        $data = $request->validate([
            'request_id' => 'nullable|exists:cutting_requests,request_id',
            'buyer_name' => 'sometimes|required|string|max:200',
            'buyer_contact' => 'nullable|string|max:100',
            'quantity_cubic_m' => 'sometimes|required|numeric|min:0',
            'species_name' => 'nullable|string|max:200',
            'unit_price' => 'nullable|numeric|min:0',
            'total_amount' => 'nullable|numeric|min:0',
            'sale_date' => 'sometimes|required|date',
            'invoice_number' => 'nullable|string|max:100|unique:timber_sales,invoice_number,' . $id . ',sale_id',
        ]);

        $sale->update($data);
        return response()->json(['message' => 'Updated', 'sale' => $sale]);
    }

    public function destroy(Request $request, $id)
    {
        $companyId = $request->user()->company->id;
        $sale = TimberSale::where('company_id', $companyId)->findOrFail($id);
        $sale->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function generateReport(Request $request, $id)
    {
        $companyId = $request->user()->company->id;
        $sale = TimberSale::with('cuttingRequest')->where('company_id', $companyId)->findOrFail($id);
        return response()->json(['sale' => $sale]);
    }
}