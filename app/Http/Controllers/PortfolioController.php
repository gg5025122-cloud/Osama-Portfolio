<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view(
            'portfolio.index',
            $this->portfolioData()
        );
    }

    public function show(string $slug): View
    {
        $data = $this->portfolioData();

        $project = $data['projects']->first(
            fn ($item) => $item->slug === $slug
        );

        abort_if($project === null, 404);

        $project->load('images');

        $data['project'] = $project;

        return view('portfolio.projects.show', $data);
    }

    private function portfolioData(): array
    {
        $owner = User::query()
            ->where('is_admin', true)
            ->with([
                'profile.skills',

                'projects' => function ($query) {
                    $query->with([
                        'category',
                        'technologies',
                    ])
                    ->orderByDesc('is_featured')
                    ->latest();
                },

                'experiences',
                'educations',
                'certificates',
                'socialLinks',
            ])
            ->orderBy('id')
            ->first();

        $profile = $owner?->profile;

        $skills = $profile?->skills ?? collect();

        $projects = $owner?->projects ?? collect();

        $experiences = $owner?->experiences ?? collect();

        $educations = $owner?->educations ?? collect();

        $certificates = $owner?->certificates ?? collect();

        $socialLinks = $owner?->socialLinks ?? collect();

        $categories = $projects
            ->pluck('category')
            ->filter()
            ->unique('id')
            ->values();

        $technologies = $projects
            ->flatMap(fn ($project) => $project->technologies)
            ->unique('id')
            ->sortBy('name')
            ->values();

        $featuredProjects = $projects
            ->where('is_featured', true)
            ->values();

        $settings = Setting::query()
            ->whereIn('key', [
                'site_title',
                'site_description',
                'contact_email',
                'footer_text',
            ])
            ->pluck('value', 'key');

        return compact(
            'owner',
            'profile',
            'skills',
            'projects',
            'categories',
            'technologies',
            'featuredProjects',
            'experiences',
            'educations',
            'certificates',
            'socialLinks',
            'settings'
        );
    }
}
