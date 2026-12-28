<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const GROUPS = [
        'site_title' => 'general',
        'site_description' => 'general',
        'contact_email' => 'contact',
        'footer_text' => 'footer',
    ];

    public function index(): View
    {
        $settings = Setting::query()
            ->whereIn('key', array_keys(self::GROUPS))
            ->pluck('value', 'key');

        return view('dashboard.settings.index', compact(
            'settings'
        ));
    }

    public function update(
        UpdateSettingRequest $request
    ): RedirectResponse {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {

            foreach ($validated as $key => $value) {

                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $value,
                        'group' => self::GROUPS[$key],
                    ]
                );

            }

        });

        return redirect()
            ->route('dashboard.settings.index')
            ->with(
                'success',
                __('Settings updated successfully.')
            );
    }
}
