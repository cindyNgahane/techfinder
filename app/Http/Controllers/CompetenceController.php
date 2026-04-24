<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{
    /**
     * Affiche la page des compétences.
     */
    public function page()
    {
        $competences_list = Competence::paginate(10);
        return view('competence', compact('competences_list'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $competences = Competence::all();
        return response()->json($competences, 200);
    }

    /**
     * Recherche des compétences par mot-clé (dans le label ou la description)
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2|max:255'
        ]);

        $keyword = $request->query('q');

        $competences = Competence::where('label_comp', 'LIKE', "%{$keyword}%")
            ->orWhere('description_comp', 'LIKE', "%{$keyword}%")
            ->get();

        return response()->json([
            'message' => 'Résultats de la recherche',
            'data' => $competences,
            'count' => $competences->count()
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'label_comp' => 'required|string|max:255',
            'description_comp' => 'nullable|string'
        ]);

        try {
            Competence::create([
                'label_comp' => $request->label_comp,
                'description_comp' => $request->description_comp
            ]);

            return redirect()->route('competence.page')->with('success', 'Compétence "' . $request->label_comp . '" créée avec succès !');
        } catch (\Exception $e) {
            return redirect()->route('competence.page')->with('error', 'Erreur lors de la création de la compétence.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Competence $competence)
    {
        return response()->json($competence, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Competence $competence)
    {
        $request->validate([
            'label_comp' => 'sometimes|required|string|max:255',
            'description_comp' => 'nullable|string'
        ]);

        $competence->update($request->only([
            'label_comp',
            'description_comp'
        ]));

        return redirect()->route('competence.page')->with('success', 'Compétence mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Competence $competence)
    {
        $competence->delete();

        return redirect()->route('competence.page')->with('success', 'Compétence supprimée avec succès');
    }
}


