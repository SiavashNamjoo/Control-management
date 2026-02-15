<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BrandingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    public function index(): View
    {
        $logo = $this->settingService->get('logo');
        $primaryColor = $this->settingService->get('primary_color') ?? '#6366f1';
        $secondaryColor = $this->settingService->get('secondary_color') ?? '#8b5cf6';

        return view('admin.branding.index', compact('logo', 'primaryColor', 'secondaryColor'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'logo' => 'nullable|image|max:2048',
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $oldLogo = $this->settingService->get('logo');
            $path = $request->file('logo')->store('logos', 'public');
            $this->settingService->set('logo', $path);

            // Delete old logo if it existed
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
        }

        if ($request->filled('primary_color')) {
            $this->settingService->set('primary_color', $request->primary_color);
        }
        if ($request->filled('secondary_color')) {
            $this->settingService->set('secondary_color', $request->secondary_color);
        }

        return redirect()->route('admin.branding.index')->with('success', 'Branding updated successfully.');
    }
}
