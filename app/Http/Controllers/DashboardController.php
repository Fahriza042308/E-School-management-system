<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Assignment;
use App\Models\Grade;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;

class DashboardController extends Controller
{   

    public function index()
    {
        $user = auth()->user();
        $data = [];

        if ($user->role === 'admin') {
            // Admin Dashboard
            $data = [
                'role' => 'admin',
                'total_users' => User::count(),
                'total_teachers' => User::where('role', 'guru')->count(),
                'total_students' => User::where('role', 'murid')->count(),
                'total_classes' => Kelas::count(),
                'total_assignments' => Assignment::count(),
                'users' => User::latest()->take(5)->get(),
                'classes' => Kelas::with('guru')->latest()->take(5)->get(),
            ];
        } elseif ($user->role === 'guru') {
            // Guru Dashboard
            $myClasses = Kelas::where('guru_id', $user->id)->get();
            
            // Get all murid for guru's classes with their class info
            $muridPerKelas = [];
            foreach ($myClasses as $class) {
                $muridPerKelas[$class->id] = [
                    'kelas' => $class,
                    'murid' => $class->murid()->get(),
                    'total_murid' => $class->murid()->count(),
                ];
            }

            $data = [
                'role' => 'guru',
                'my_classes' => $myClasses,
                'total_classes' => $myClasses->count(),
                'total_assignments' => Assignment::where('guru_id', $user->id)->count(),
                'total_grades_given' => Grade::whereHas('assignment', function ($query) use ($user) {
                    $query->where('guru_id', $user->id);
                })->count(),
                'murid_per_kelas' => $muridPerKelas,
                'recent_assignments' => Assignment::where('guru_id', $user->id)
                    ->with('kelas')
                    ->latest()
                    ->take(5)
                    ->get(),
            ];
        } elseif ($user->role === 'murid') {
            // Murid Dashboard
            $myClasses = $user->classes()->get();
            $classIds = $myClasses->pluck('id')->toArray();
            
            $activeAssignments = Assignment::whereIn('kelas_id', $classIds)
                ->where('tanggal_deadline', '>', now())
                ->with(['kelas', 'submissions' => function ($query) use ($user) {
                    $query->where('murid_id', $user->id);
                }])
                ->latest()
                ->get();

            $allAssignments = Assignment::whereIn('kelas_id', $classIds)
                ->with(['kelas', 'submissions' => function ($query) use ($user) {
                    $query->where('murid_id', $user->id);
                }])
                ->latest()
                ->get();

            $myGrades = Grade::where('murid_id', $user->id)
                ->with('assignment')
                ->get();

            $data = [
                'role' => 'murid',
                'my_classes' => $myClasses,
                'total_classes' => $myClasses->count(),
                'active_assignments' => $activeAssignments,
                'total_active_assignments' => $activeAssignments->count(),
                'total_assignments' => $allAssignments->count(),
                'grades' => $myGrades,
                'total_grades' => $myGrades->count(),
                'average_grade' => $myGrades->count() > 0 ? round($myGrades->avg('nilai'), 2) : 0,
            ];
        }

        return view('dashboard', $data);
    }
}
