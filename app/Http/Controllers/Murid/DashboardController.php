<?php

namespace App\Http\Controllers\Murid;

use App\Models\Kelas;
use App\Models\Assignment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:murid']);
    }

    public function index()
    {
        $classes = auth()->user()->classes()->get();
        $assignments = Assignment::whereIn('kelas_id', $classes->pluck('id'))->latest()->get();
        $grades = auth()->user()->grades()->latest()->get();

        return view('murid.dashboard', compact('classes', 'assignments', 'grades'));
    }

    public function myClasses()
    {
        $classes = auth()->user()->classes()->get();
        return view('murid.classes', compact('classes'));
    }

    public function myAssignments()
    {
        $classes = auth()->user()->classes()->pluck('id');
        $assignments = Assignment::whereIn('kelas_id', $classes)->with('kelas')->get();
        return view('murid.assignments', compact('assignments'));
    }

    public function myGrades()
    {
        $grades = auth()->user()->grades()->with('assignment')->get();
        return view('murid.grades', compact('grades'));
    }
}
