<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function index(): View
    {
        $rawSlides = SiteSetting::getRawHeroSlides();
        $slides = [];


        

        foreach ($rawSlides as $index => $path) {
            $isDefault = $path === SiteSetting::DEFAULT_HERO_CIRCULAR_IMAGE;
            $url = $isDefault
                ? asset(SiteSetting::DEFAULT_HERO_CIRCULAR_IMAGE)
                : (Storage::disk('public')->exists($path) ? asset('storage/' . ltrim($path, '/')) : null);

            if ($url) {
                $slides[] = [
                    'index' => $index,
                    'path' => $path,
                    'url' => $url,
                    'is_default' => $isDefault,
                ];
            }
        }

        $isHidden = empty($slides);
        $hasCustom = collect($slides)->contains(fn($s) => !$s['is_default']);

        return view('admin.site-settings.index', compact('slides', 'isHidden', 'hasCustom'));
    }

    public function updateHeroImage(Request $request): RedirectResponse
    {
        $request->validate([
            'hero_circular_images' => ['required', 'array', 'min:1'],
            'hero_circular_images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'hero_circular_images.required' => app()->getLocale() === 'ar'
                ? 'يرجى اختيار صورة واحدة على الأقل.'
                : 'Please select at least one image.',
            'hero_circular_images.*.image' => app()->getLocale() === 'ar'
                ? 'جميع الملفات المختارة يجب أن تكون صوراً صالحة.'
                : 'All selected files must be valid images.',
            'hero_circular_images.*.max' => app()->getLocale() === 'ar'
                ? 'الحد الأقصى لحجم كل صورة هو 5 ميجابايت.'
                : 'Maximum size per image is 5 MB.',
        ]);

        $slides = SiteSetting::getRawHeroSlides();

        foreach ($request->file('hero_circular_images', []) as $file) {
            $filename = 'hero-slide-' . time() . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('site', $filename, 'public');
            $slides[] = $path;
        }

        SiteSetting::setValue(SiteSetting::HERO_CIRCULAR_SLIDES_KEY, json_encode(array_values($slides)));

        return back()->with(
            'success',
            app()->getLocale() === 'ar'
                ? 'تمت إضافة الصور إلى سلايدر الإطار الدائري بنجاح.'
                : 'Images added to the circular hero slider successfully.'
        );
    }

    public function destroySlide(Request $request): RedirectResponse
    {
        $index = (int) $request->input('index', -1);
        $slides = SiteSetting::getRawHeroSlides();

        if (!isset($slides[$index])) {
            return back();
        }

        $removed = $slides[$index];
        unset($slides[$index]);
        $slides = array_values($slides);

        if (
            $removed !== SiteSetting::DEFAULT_HERO_CIRCULAR_IMAGE
            && Storage::disk('public')->exists($removed)
        ) {
            Storage::disk('public')->delete($removed);
        }

        SiteSetting::setValue(SiteSetting::HERO_CIRCULAR_SLIDES_KEY, json_encode($slides));

        return back()->with(
            'success',
            app()->getLocale() === 'ar'
                ? 'تم حذف الصورة من السلايدر بنجاح.'
                : 'Slide removed successfully.'
        );
    }

    public function moveSlide(Request $request): RedirectResponse
    {
        $index = (int) $request->input('index', -1);
        $direction = $request->input('direction', 'up');
        $slides = SiteSetting::getRawHeroSlides();

        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if (isset($slides[$index], $slides[$target])) {
            [$slides[$index], $slides[$target]] = [$slides[$target], $slides[$index]];
            SiteSetting::setValue(SiteSetting::HERO_CIRCULAR_SLIDES_KEY, json_encode(array_values($slides)));
        }

        return back();
    }

    public function destroyHeroImage(): RedirectResponse
    {
        $this->deleteAllCustomSlides();
        SiteSetting::setValue(SiteSetting::HERO_CIRCULAR_SLIDES_KEY, json_encode([]));
        SiteSetting::setValue(SiteSetting::HERO_CIRCULAR_IMAGE_KEY, 'none');

        return back()->with(
            'success',
            app()->getLocale() === 'ar'
                ? 'تم حذف وإخفاء جميع صور الإطار الدائري من الصفحة الرئيسية.'
                : 'All circular hero images removed and hidden.'
        );
    }

    public function restoreHeroImage(): RedirectResponse
    {
        $this->deleteAllCustomSlides();
        SiteSetting::forgetValue(SiteSetting::HERO_CIRCULAR_SLIDES_KEY);
        SiteSetting::forgetValue(SiteSetting::HERO_CIRCULAR_IMAGE_KEY);

        return back()->with(
            'success',
            app()->getLocale() === 'ar'
                ? 'تمت استعادة الصورة الافتراضية للإطار الدائري بنجاح.'
                : 'Default circular hero image restored successfully.'
        );
    }

    private function deleteAllCustomSlides(): void
    {
        foreach (SiteSetting::getRawHeroSlides() as $path) {
            if (
                $path !== SiteSetting::DEFAULT_HERO_CIRCULAR_IMAGE
                && Storage::disk('public')->exists($path)
            ) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
