<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageTextController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    /** Default keys and human-readable labels */
    protected function getFields(): array
    {
        return [
            'Home' => [
                'page_home_hero_title' => 'Hero Title',
                'page_home_hero_subtitle' => 'Hero Subtitle',
                'page_home_intro' => 'Home Intro Text',
            ],
            'About' => [
                'page_about_intro' => 'About Intro',
            ],
            'Contact' => [
                'page_contact_intro' => 'Contact Intro',
            ],
        ];
    }

    public function index(): View
    {
        $fields = $this->getFields();
        $settings = $this->settingService->all();

        return view('admin.page-text.index', compact('fields', 'settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'texts' => 'required|array',
        ]);

        foreach ($request->texts as $key => $value) {
            $this->settingService->set($key, $value ?? '');
        }

        return redirect()->route('admin.page-text.index')->with('success', 'Page text updated successfully.');
    }
}
