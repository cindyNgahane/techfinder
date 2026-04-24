<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Intervention;

class InterventionController extends Controller
{
    public function index()
    {
        $interventions = Intervention::all();
        return response()->json($interventions, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_int' => 'required|date',
            'note_int' => 'nullable|integer|min:0|max:20',
            'commentaire_int' => 'nullable|string',
            'code_user_client' => 'required|string',
            'code_user_techn' => 'required|string',
            'code_comp' => 'required|integer'
        ]);

        $intervention = Intervention::create($request->all());

        return response()->json($intervention ,201);
    }

    public function show(Intervention $intervention)
    {
        return response()->json($intervention,200);
    }

    public function update(Request $request, Intervention $intervention)
    {
        $request->validate([
            'date_int' => 'sometimes|date',
            'note_int' => 'nullable|integer|min:0|max:20',
            'commentaire_int' => 'nullable|string',
            'code_user_client' => 'sometimes|string',
            'code_user_techn' => 'sometimes|string',
            'code_comp' => 'sometimes|integer'
        ]);

        $intervention->update($request->only([
            'date_int', 'note_int', 'commentaire_int', 'code_user_client', 'code_user_techn', 'code_comp'
        ]));

        return response()->json($intervention ,200);
    }

    public function destroy(Intervention $intervention)
    {
        $intervention->delete();
        return response()->json($intervention,200);
    }
}
