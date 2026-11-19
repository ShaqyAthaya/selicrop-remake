<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentChange;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteContentController extends Controller
{
    public function edit(): View
    {
        abort_unless(Schema::hasTable('site_settings'), 503);

        return view('admin.site-content.edit', [
            'settings' => SiteSetting::query()->pluck('value', 'key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('site_settings'), 503);

        $validated = $request->validate([
            'company_description' => ['required', 'string', 'max:5000'],
            'contact_address' => ['required', 'string', 'max:1000'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:100'],
            'working_hours' => ['required', 'string', 'max:1000'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', 'url:http,https', 'max:2048'],
            'home_title' => ['required', 'string', 'max:255'],
            'home_description' => ['required', 'string', 'max:1000'],
            'home_button_text' => ['required', 'string', 'max:100'],
            'home_button_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! str_starts_with($value, '/') && ! filter_var($value, FILTER_VALIDATE_URL)) {
                    $fail('Tautan harus berupa URL atau path lokal.');
                }

                if (str_starts_with($value, '//')) {
                    $fail('Tautan tidak valid.');
                }
            }],
            'home_services' => ['required', 'string', 'max:5000'],
            'home_advantages' => ['required', 'string', 'max:5000'],
            'home_faq' => ['required', 'string', 'max:10000'],
            'seo_home_title' => ['required', 'string', 'max:255'],
            'seo_home_description' => ['required', 'string', 'max:500'],
            'seo_home_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'extensions:jpeg,jpg,png,webp'],
            'seo_blog_title' => ['required', 'string', 'max:255'],
            'seo_blog_description' => ['required', 'string', 'max:500'],
            'seo_blog_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'extensions:jpeg,jpg,png,webp'],
            'seo_products_title' => ['required', 'string', 'max:255'],
            'seo_products_description' => ['required', 'string', 'max:500'],
            'seo_products_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'extensions:jpeg,jpg,png,webp'],
            'seo_services_title' => ['required', 'string', 'max:255'],
            'seo_services_description' => ['required', 'string', 'max:500'],
            'seo_services_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'extensions:jpeg,jpg,png,webp'],
            'seo_projects_title' => ['required', 'string', 'max:255'],
            'seo_projects_description' => ['required', 'string', 'max:500'],
            'seo_projects_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'extensions:jpeg,jpg,png,webp'],
        ]);

        $admin = $request->user('admin');
        DB::transaction(function () use ($validated, $admin): void {
            foreach ($validated as $key => $value) {
                if (str_starts_with($key, 'seo_') && str_ends_with($key, '_image')) {
                    if ($value) {
                        $previous = SiteSetting::query()->where('key', $key)->value('value');
                        $newPath = $value->store('seo', 'public');
                        if (! $newPath) {
                            throw new \RuntimeException('Gagal menyimpan gambar SEO.');
                        }
                        $value = $newPath;
                        if ($previous) {
                            DB::afterCommit(fn () => Storage::disk('public')->delete($previous));
                        }
                    } else {
                        continue;
                    }
                }

                if (is_array($value)) {
                    $value = json_encode($value, JSON_THROW_ON_ERROR);
                }

                $setting = SiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'admin_id' => $admin->id]);
                ContentChange::create([
                    'content_type' => 'setting',
                    'content_id' => $setting->id,
                    'admin_id' => $admin->id,
                    'action' => 'updated',
                    'changed_at' => now(),
                ]);
            }
        });

        return redirect()->route('admin.site-content.edit')->with('status', 'Informasi situs berhasil diperbarui.');
    }

    public static function values(): array
    {
        return SiteSetting::query()->pluck('value', 'key')->all();
    }
}
