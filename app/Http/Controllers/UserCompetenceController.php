<?php

namespace App\Http\Controllers;

use App\Models\User_Competence;
use Illuminate\Http\Request;

class UserCompetenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = User_Competence::with('utilisateur', 'competence')->get();
        return response()->json($data, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code_user' => 'required|string',
            'code_comp' => 'required|integer'
        ]);

        $userCompetence = User_Competence::create($request->all());

        return response()->json([
            'message' => 'Compétence attribuée à l\'utilisateur',
            'data' => $userCompetence
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User_Competence $userCompetence)
    {
        return response()->json($userCompetence->load('utilisateur', 'competence'), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User_Competence $userCompetence)
    {
        $request->validate([
            'code_user' => 'sometimes|required|string',
            'code_comp' => 'sometimes|required|integer'
        ]);

        $userCompetence->update($request->only(['code_user', 'code_comp']));

        return response()->json([
            'message' => 'Relation mise à jour',
            'data' => $userCompetence
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User_Competence $userCompetence)
    {
        $userCompetence->delete();

        return response()->json([
            'message' => 'Relation supprimée avec succès'
        ], 204);
    }
}
