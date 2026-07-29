<?php
namespace App\Http\Controllers\Officer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReplantationRecord;

class ReplantationController extends Controller
{
    public function index()
    {
        return response()->json(ReplantationRecord::with(['forestArea', 'company'])->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'forest_area_id' => 'nullable|exists:forest_areas,area_id',
            'species_name' => 'required|string',
            'trees_planted' => 'required|numeric',
            'survival_rate' => 'nullable|numeric',
            'planted_date' => 'required|date',
        ]);

        // The actual column on the table is `planting_date`, not `planted_date`.
        $validated['planting_date'] = $validated['planted_date'];
        unset($validated['planted_date']);

        $record = ReplantationRecord::create($validated);
        return response()->json(['message' => 'Created', 'record' => $record]);
    }

    public function update(Request $request, $id)
    {
        $record = ReplantationRecord::findOrFail($id);

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'forest_area_id' => 'nullable|exists:forest_areas,area_id',
            'species_name' => 'required|string',
            'trees_planted' => 'required|numeric',
            'survival_rate' => 'nullable|numeric',
            'planted_date' => 'required|date',
        ]);

        $validated['planting_date'] = $validated['planted_date'];
        unset($validated['planted_date']);

        $record->update($validated);
        return response()->json(['message' => 'Updated']);
    }

    public function destroy($id)
    {
        ReplantationRecord::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}