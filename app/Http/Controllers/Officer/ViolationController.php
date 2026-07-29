<?php
namespace App\Http\Controllers\Officer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Violation;

class ViolationController extends Controller
{
    public function index()
    {
        return response()->json(Violation::with(['forestArea', 'company', 'reporter'])->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $violation = Violation::create($request->all());
        return response()->json(['message' => 'Created', 'violation' => $violation]);
    }

    public function update(Request $request, $id)
    {
        $violation = Violation::findOrFail($id);
        $violation->update($request->all());
        return response()->json(['message' => 'Updated']);
    }

    public function destroy($id)
    {
        Violation::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
