<?php

namespace App\Http\Controllers;
use App\Models\SubjectModel;

use Illuminate\Http\Request;

class SubjectModelController extends Controller
{
   public function index()
    {
        $subjects = \App\Models\SubjectModel::all();
        return view('admin.subjects', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'SubjectName' => 'required|string|max:255',
        ]);

        SubjectModel::create($request->all());

        return redirect()->route('subjects.index')->with('success', 'Matéria criada com sucesso.');
    }

    public function show($id)
    {
        $subject = SubjectModel::findOrFail($id);
        return view('subjects.show', compact('subject'));
    }

    public function edit($id)
    {
        $subject = SubjectModel::findOrFail($id);
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'SubjectName' => 'required|string|max:255',
        ]);

        $subject = SubjectModel::findOrFail($id);
        $subject->update($request->all());

        return redirect()->route('subjects.index')->with('success', 'Matéria atualizada com sucesso.');
    }

    public function destroy($id)
    {
        $subject = SubjectModel::findOrFail($id);
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Matéria deletada com sucesso.');
    }
}
