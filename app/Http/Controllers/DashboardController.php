<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mood;
use App\Models\Appointment;
use App\Models\UserModule;
use App\Models\CommunityPost;
use Carbon\Carbon;
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $streak = 0;
        $lastMoodDate = Mood::where('user_id', $user->id)->latest('created_at')->value('created_at');
        if ($lastMoodDate) {
            $lastMoodDate = Carbon::parse($lastMoodDate);
            if ($lastMoodDate->isToday() || $lastMoodDate->isYesterday()) {
                $streak = 1;
            }
        }
        $moodEntriesCount = Mood::where('user_id', $user->id)->count();
        $modulesCompletedCount = UserModule::where('user_id', $user->id)->where('status', 'completed')->count();
        $communityPostsCount = CommunityPost::where('user_id', $user->id)->count(); 
        $upcomingSessions = Appointment::where('user_id', $user->id)
            ->where('appointment_time', '>', now())
            ->with('therapist')
            ->orderBy('appointment_time', 'asc')
            ->take(2)
            ->get();
        $recentMoods = Mood::where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();
        return view('dashboard', compact(
            'streak',
            'moodEntriesCount',
            'modulesCompletedCount',
            'communityPostsCount',
            'upcomingSessions',
            'recentMoods'
        ));
    }
}
