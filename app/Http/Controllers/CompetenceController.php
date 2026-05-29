<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{
    public function index()
    {
        $competences = Competence::all();
        return view('competences.index', compact('competences'));
    }

    public function create()
    {
        return view('competences.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        Competence::create($data);

        return redirect()->route('competences.index')->with('success', 'Compétence ajoutée avec succès');
    }

    public function show(Competence $competence)
    {
        return view('competences.show', compact('competence'));
    }

    public function edit(Competence $competence)
    {
        return view('competences.edit', compact('competence'));
    }

    public function update(Request $request, Competence $competence)
    {
        $request->validate([
            'libelle' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($competence->image && file_exists(public_path('images/' . $competence->image))) {
                unlink(public_path('images/' . $competence->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        $competence->update($data);

        return redirect()->route('competences.index')->with('success', 'Compétence modifiée avec succès');
    }

    public function destroy(Competence $competence)
    {
        if ($competence->image && file_exists(public_path('images/' . $competence->image))) {
            unlink(public_path('images/' . $competence->image));
        }

        $competence->delete();

        return redirect()->route('competences.index')->with('success', 'Compétence supprimée avec succès');
    }
}