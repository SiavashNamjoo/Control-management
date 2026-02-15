<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    public function index(): View
    {
        $banner = [
            'image' => $this->settingService->get('banner_image'),
            'title' => $this->settingService->get('banner_title') ?? 'Your Headline Here',
            'subtitle' => $this->settingService->get('banner_subtitle') ?? '',
            'cta_text' => $this->settingService->get('banner_cta_text') ?? 'Learn More',
            'cta_link' => $this->settingService->get('banner_cta_link') ?? '#',
        ];

        return view('admin.banner.index', compact('banner'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'banner_image' => 'nullable|image|max:2048',
            'banner_title' => 'nullable|string|max:255',
            'banner_subtitle' => 'nullable|string',
            'banner_cta_text' => 'nullable|string|max:100',
            'banner_cta_link' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('banner_image')) {
            $oldImage = $this->settingService->get('banner_image');
            $path = $request->file('banner_image')->store('banners', 'public');
            $this->settingService->set('banner_image', $path);

            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $this->settingService->set('banner_title', $request->banner_title ?? '');
        $this->settingService->set('banner_subtitle', $request->banner_subtitle ?? '');
        $this->settingService->set('banner_cta_text', $request->banner_cta_text ?? '');
        $this->settingService->set('banner_cta_link', $request->banner_cta_link ?? '');

        return redirect()->route('admin.banner.index')->with('success', 'Banner updated successfully.');
    }
}
