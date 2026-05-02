<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PageTranslationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::query()
            ->orderBy('key')
            ->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'template' => 'nullable|string|max:255',

            'hero_title' => 'nullable|string|max:255',
            'hero_breadcrumb' => 'nullable|string|max:255',
            'story_title' => 'nullable|string|max:255',
            'story_body' => 'nullable|string',
            'why_title' => 'nullable|string|max:255',
            'why_text' => 'nullable|string',
            'trusted_title' => 'nullable|string|max:255',
            'trusted_text' => 'nullable|string',

            'hero_image' => 'nullable|image|max:4096',
            'slider_images' => 'nullable|array',
            'slider_images.*' => 'image|max:4096',
            'video_bg_image' => 'nullable|image|max:4096',
            'video_url' => 'nullable|string|max:500',

            'is_active' => 'nullable|boolean',
        ]);

        $adminLocale = (string) config('locales.admin_input_locale', 'tr'); // always TR input

        $storedHeroImage = null;
        if ($request->hasFile('hero_image')) {
            $storedHeroImage = $request->file('hero_image')->store('pages', 'public');
        }

        $storedVideoBg = null;
        if ($request->hasFile('video_bg_image')) {
            $storedVideoBg = $request->file('video_bg_image')->store('pages', 'public');
        }

        $storedSliderImages = null;
        if ($request->hasFile('slider_images')) {
            $storedSliderImages = collect($request->file('slider_images'))
                ->filter()
                ->map(fn ($f) => $f->store('pages', 'public'))
                ->values()
                ->all();
        }

        $patch = [
            'template' => $validated['template'] ?? $page->template,
            'hero_image' => $storedHeroImage ?? $page->hero_image,
            'slider_images' => $storedSliderImages ?? ($page->slider_images ?? []),
            'video_bg_image' => $storedVideoBg ?? $page->video_bg_image,
            'video_url' => $validated['video_url'] ?? $page->video_url,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ];

        $jsonFields = [
            'hero_title',
            'hero_breadcrumb',
            'story_title',
            'story_body',
            'why_title',
            'why_text',
            'trusted_title',
            'trusted_text',
        ];

        foreach ($jsonFields as $field) {
            $existing = (array) ($page->{$field} ?? []);
            $incoming = $validated[$field] ?? null;
            if ($incoming !== null) {
                $existing[$adminLocale] = $incoming;
                $patch[$field] = $existing;
            }
        }

        $page->update($patch);

        // Auto-translate from TR to all other locales after save
        app(PageTranslationService::class)->translate($page, $adminLocale, overwrite: true);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Sayfa güncellendi. Çeviriler otomatik olarak oluşturuldu.');
    }

    public function translate(Page $page, PageTranslationService $svc)
    {
        $svc->translate($page, (string) config('locales.admin_input_locale', 'tr'), overwrite: true);

        return back()->with('success', 'Çeviriler oluşturuldu.');
    }
}

