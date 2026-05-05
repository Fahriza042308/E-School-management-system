<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MuridAssignmentController extends Controller
{
    /**
     * Store the submission for an assignment
     */
    public function submit(Request $request, Assignment $assignment)
    {
        // Verify user is a student
        if (Auth::user()->role !== 'murid') {
            abort(403, 'Hanya murid yang bisa mengumpulkan tugas');
        }

        // Verify user is in the class
        $userClassIds = Auth::user()->classes()->pluck('kelas_id')->toArray();
        if (!in_array($assignment->kelas_id, $userClassIds)) {
            abort(403, 'Anda tidak terdaftar di kelas ini');
        }

        // Validate request
        $validated = $request->validate([
            'jawaban' => 'required|string|min:10',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        // Check if submission already exists
        $submission = AssignmentSubmission::firstOrCreate(
            [
                'murid_id' => Auth::id(),
                'assignment_id' => $assignment->id,
            ],
            [
                'jawaban' => $validated['jawaban'],
                'is_submitted' => false,
            ]
        );

        // Update if exists
        if ($submission->wasRecentlyCreated === false) {
            $submission->update([
                'jawaban' => $validated['jawaban'],
            ]);
        }

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('submissions/' . $assignment->id, 'public');
            $submission->update(['file_path' => $filePath]);
        }

        // Mark as submitted
        $submission->update([
            'is_submitted' => true,
            'submitted_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Jawaban berhasil dikumpulkan. Tunggu guru untuk memberikan nilai.');
    }

    /**
     * View submission detail (murid only see their own)
     */
    public function show(Assignment $assignment)
    {
        // Verify user is a student
        if (Auth::user()->role !== 'murid') {
            abort(403, 'Unauthorized');
        }

        $submission = AssignmentSubmission::where('murid_id', Auth::id())
            ->where('assignment_id', $assignment->id)
            ->firstOrFail();

        return view('murid.submission-detail', [
            'assignment' => $assignment,
            'submission' => $submission,
        ]);
    }
}
