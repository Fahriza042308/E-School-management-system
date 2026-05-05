<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClassController extends Controller
{
    public function index()
    {
        $classes = Kelas::with('guru')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $gurus = User::where('role', 'guru')->get();
        return view('admin.classes.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string',
            'guru_id' => 'required|exists:users,id',
            'deskripsi' => 'nullable|string',
        ]);

        Kelas::create($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil dibuat');
    }

    public function edit(Kelas $class)
    {
        $gurus = User::where('role', 'guru')->get();
        return view('admin.classes.edit', compact('class', 'gurus'));
    }

    public function update(Request $request, Kelas $class)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string',
            'guru_id' => 'required|exists:users,id',
            'deskripsi' => 'nullable|string',
        ]);

        $class->update($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil diperbarui');
    }

    public function destroy(Kelas $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil dihapus');
    }
}
