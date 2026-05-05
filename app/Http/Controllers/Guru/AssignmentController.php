<?php

namespace App\Http\Controllers\Guru;

use App\Models\Assignment;
use App\Models\Kelas;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::where('guru_id', auth()->id())->get();
        return view('guru.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $classes = Kelas::where('guru_id', auth()->id())->get();
        return view('guru.assignments.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'required|string',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal_deadline' => 'required|date',
        ]);

        $validated['guru_id'] = auth()->id();
        Assignment::create($validated);

        return redirect()->route('guru.assignments.index')->with('success', 'Tugas berhasil dibuat');
    }

    public function edit(Assignment $assignment)
    {
        $classes = Kelas::where('guru_id', auth()->id())->get();
        return view('guru.assignments.edit', compact('assignment', 'classes'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'deskripsi' => 'required|string',
            'tanggal_deadline' => 'required|date',
        ]);

        $assignment->update($validated);

        return redirect()->route('guru.assignments.index')->with('success', 'Tugas berhasil diperbarui');
    }

    public function destroy(Assignment $assignment)
    {
        $this->authorize('delete', $assignment);
        $assignment->delete();
        return redirect()->route('guru.assignments.index')->with('success', 'Tugas berhasil dihapus');
    }

    /**
     * Show submissions for a specific assignment
     */
    public function submissions(Assignment $assignment)
    {
        // Verify this is the guru's assignment
        if ($assignment->guru_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $submissions = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->with('murid')
            ->orderBy('submitted_at', 'desc')
            ->get();

        return view('guru.assignments.submissions', compact('assignment', 'submissions'));
    }

    /**
     * Show a specific submission detail
     */
    public function viewSubmission(Assignment $assignment, AssignmentSubmission $submission)
    {
        // Verify this is the guru's assignment and the submission belongs to this assignment
        if ($assignment->guru_id !== auth()->id() || $submission->assignment_id !== $assignment->id) {
            abort(403, 'Unauthorized');
        }

        return view('guru.assignments.submission-detail', compact('assignment', 'submission'));
    }
}
