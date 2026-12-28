<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $profile = $user->profile;

        // Main statistics
        $stats = [
            'projects' => $user->projects()->count(),

            'skills' => $profile?->skills()->count() ?? 0,

            'experiences' => $user->experiences()->count(),

            'educations' => $user->educations()->count(),

            'certificates' => $user->certificates()->count(),

            'messages' => ContactMessage::byStatus(
                ContactMessage::STATUS_NEW
            )->count(),
        ];

        // Recent projects
        $recentProjects = $user->projects()
            ->with('category')
            ->latest()
            ->limit(5)
            ->get();

        // Recent messages
        $recentMessages = ContactMessage::query()
            ->latest()
            ->limit(4)
            ->get();

        // Last six calendar months
        $start = now()
            ->startOfMonth()
            ->subMonths(5);

        $end = $start->copy()
            ->addMonths(6);

        // Monthly projects
        $monthlyProjects = $user->projects()
            ->where('created_at', '>=', $start)
            ->where('created_at', '<', $end)
            ->get(['created_at'])
            ->countBy(
                fn ($project) =>
                    $project->created_at->format('Y-m')
            );

        // Monthly messages
        $monthlyMessages = ContactMessage::query()
            ->where('created_at', '>=', $start)
            ->where('created_at', '<', $end)
            ->get(['created_at'])
            ->countBy(
                fn ($message) =>
                    $message->created_at->format('Y-m')
            );

        $months = [];

        $projectCounts = [];

        $messageCounts = [];

        for ($i = 0; $i < 6; $i++) {

            $month = $start->copy()
                ->addMonths($i);

            $key = $month->format('Y-m');

            $months[] = $month->translatedFormat('M Y');

            $projectCounts[] = $monthlyProjects->get(
                $key,
                0
            );

            $messageCounts[] = $monthlyMessages->get(
                $key,
                0
            );
        }

        // Project distribution
        $distribution = $user->projects()
            ->with('category:id,name')
            ->get(['id', 'category_id'])
            ->countBy(
                fn ($project) =>
                    $project->category?->name
                    ?? __('Uncategorized')
            )
            ->sortDesc();

        // Profile completion
        $profileFields = [
            'Full name' => filled($user->name),

            'Job title' => filled($profile?->job_title),

            'Biography' => filled($profile?->bio),

            'Location' => filled($profile?->location),

            'Profile photo' =>
                filled($profile?->avatar) &&
                Storage::disk('public')->exists(
                    $profile->avatar
                ),

            'Resume' =>
                filled($profile?->cv_file) &&
                Storage::disk('public')->exists(
                    $profile->cv_file
                ),
        ];

        $completedFields = collect($profileFields)
            ->filter()
            ->count();

        $profileCompletion = (int) round(
            $completedFields / count($profileFields) * 100
        );

        // Chart data
        $chartData = [
            'translations' => [
                'projects' => __('Projects'),
                'messages' => __('Messages'),
            ],

            'activity' => [
                'labels' => $months,
                'projects' => $projectCounts,
                'messages' => $messageCounts,
            ],

            'distribution' => [
                'labels' => $distribution->keys()->all(),
                'values' => $distribution->values()->all(),
            ],
        ];

        return view('dashboard.index', compact(
            'stats',
            'recentProjects',
            'recentMessages',
            'profileFields',
            'profileCompletion',
            'completedFields',
            'chartData'
        ));
    }
}
