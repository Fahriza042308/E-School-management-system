<?php

namespace App\Http\Controllers\Guru;

use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GradeController extends Controller
{

    public function index()
    {
        $grades = Grade::whereHas('assignment', function ($query) {
            $query->where('guru_id', auth()->id());
        })->get();

        return view('guru.grades.index', compact('grades'));
    }

    public function create()
    {
        return view('guru.grades.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'murid_id' => 'required|exists:users,id',
            'assignment_id' => 'required|exists:assignments,id',
            'nilai' => 'required|numeric|min:0|max:100',
            'komentar' => 'nullable|string',
        ]);

        Grade::create($validated);

        return redirect()->route('guru.grades.index')->with('success', 'Nilai berhasil ditambahkan');
    }

    public function edit(Grade $grade)
    {
        return view('guru.grades.edit', compact('grade'));
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
            'komentar' => 'nullable|string',
        ]);

        $grade->update($validated);

        return redirect()->route('guru.grades.index')->with('success', 'Nilai berhasil diperbarui');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('guru.grades.index')->with('success', 'Nilai berhasil dihapus');
    }
}
