<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $settings = SystemSetting::allAsMap();

        if ($request->expectsJson()) {
            return response()->json(['data' => $settings]);
        }

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'institution_name' => ['sometimes', 'required', 'string', 'max:255'],
            'academic_year' => ['sometimes', 'required', 'string', 'max:30'],
            'default_license' => ['sometimes', 'required', 'string', 'max:255'],
            'desk_email' => ['sometimes', 'required', 'email', 'max:255'],
            'max_similarity_index' => ['sometimes', 'numeric', 'min:5', 'max:30'],
            'turnaround_target_days' => ['sometimes', 'integer', 'min:1', 'max:30'],
            'auto_archive_superseded' => ['sometimes', 'boolean'],
            'auto_route_feedback' => ['sometimes', 'boolean'],
            'maintenance_mode' => ['sometimes', 'boolean'],
        ]);

        $groups = [
            'institution_name' => 'general',
            'academic_year' => 'general',
            'default_license' => 'general',
            'desk_email' => 'general',
            'max_similarity_index' => 'automation',
            'turnaround_target_days' => 'automation',
            'auto_archive_superseded' => 'automation',
            'auto_route_feedback' => 'automation',
            'maintenance_mode' => 'governance',
        ];

        foreach ($validated as $key => $value) {
            SystemSetting::setValue($key, $value, $groups[$key] ?? 'general');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'System configuration saved.',
                'data' => SystemSetting::allAsMap(),
            ]);
        }

        return back()->with('success', 'System configuration updated.');
    }
}
