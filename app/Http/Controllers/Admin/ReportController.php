<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mood;
use App\Models\Appointment;
use App\Models\User;
use App\Models\CommunityPost;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function moods(Request $request)
    {
        $query = Mood::with('user');

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by mood score
        if ($request->filled('mood_score')) {
            $query->where('mood_score', $request->mood_score);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $moods = $query->latest()->paginate(20);
        $users = User::all();

        // Statistics
        $stats = [
            'total' => Mood::count(),
            'average_score' => round(Mood::avg('mood_score'), 2),
            'today' => Mood::whereDate('created_at', today())->count(),
            'this_week' => Mood::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];

        return view('admin.reports.moods', compact('moods', 'users', 'stats'));
    }

    public function appointments(Request $request)
    {
        $query = Appointment::with(['user', 'therapist']);

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('appointment_time', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('appointment_time', '<=', $request->end_date);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by therapist
        if ($request->filled('therapist_id')) {
            $query->where('therapist_id', $request->therapist_id);
        }

        $appointments = $query->latest('appointment_time')->paginate(20);
        $therapists = \App\Models\Therapist::all();

        // Statistics
        $stats = [
            'total' => Appointment::count(),
            'scheduled' => Appointment::where('status', 'scheduled')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
        ];

        return view('admin.reports.appointments', compact('appointments', 'therapists', 'stats'));
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_moods' => Mood::count(),
            'total_appointments' => Appointment::count(),
            'total_posts' => CommunityPost::count(),
            'today_moods' => Mood::whereDate('created_at', today())->count(),
            'today_appointments' => Appointment::whereDate('appointment_time', today())->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentMoods = Mood::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentMoods'));
    }
}
