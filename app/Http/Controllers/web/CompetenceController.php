<?php

namespace App\Http\Controllers\web;
use App\Models\Utilisateur ;
use App\Http\Controllers\Controller;
use App\Models\Competence;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{
    public function index()
    {
        $competences_list = Competence::paginate(10);
        return view('competence', compact('competences_list'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label_comp' => 'required|string',
            'description_comp' => 'required|string',
        ]);

        Competence::create($validated);

        return redirect()->route('web.competences.index');
    }

    public function search(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string'
        ]);

        $keyword = $request->keyword;

        $competences_list = Competence::where('label_comp', 'like', "%{$keyword}%")
            ->orWhere('description_comp', 'like', "%{$keyword}%")
            ->get();

        return view('competence', compact('competences_list'));
    }

    public function edit(int $id)
    {
        $competence = Competence::findOrFail($id);

        return view('edit', compact('competence'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'label_comp' => 'required|string',
            'description_comp' => 'required|string',
        ]);

        $competence = Competence::findOrFail($id);
        $competence->update($validated);

        if ($request->expectsJson()) {
            return response()->json($competence);
        }

        return redirect()->route('web.competences.index');
    }

    public function destroy(int $id)
    {
        $competence = Competence::findOrFail($id);
        $competence->delete();

        return redirect()->route('web.competences.index');
    }
}
