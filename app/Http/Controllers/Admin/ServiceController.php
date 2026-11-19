<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentChange;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()->latest()->paginate(15),
            'archivedServices' => Service::onlyTrashed()->latest('deleted_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $action = $data['action'];
        $image = $data['image'] ?? null;
        unset($data['action'], $data['image']);
        $service = new Service($data);
        $service->is_visible = $action === 'publish';
        $service->admin()->associate($request->user('admin'));
        if ($image) {
            $service->image_path = $image->store('services', 'public');
        }
        $service->save();
        $this->recordChange($service, $request, 'created');

        return redirect()->route('admin.services.index')->with('status', 'Layanan berhasil disimpan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', ['service' => $service]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validatedData($request, $service);
        $action = $data['action'];
        $image = $data['image'] ?? null;
        unset($data['action'], $data['image']);
        $service->fill($data);
        if ($service->trashed()) {
            $service->restore();
        }
        $service->is_visible = $action === 'publish';
        $service->admin()->associate($request->user('admin'));
        if ($image) {
            if ($service->image_path) {
                Storage::disk('public')->delete($service->image_path);
            }
            $service->image_path = $image->store('services', 'public');
        }
        $service->save();
        $this->recordChange($service, $request, $action === 'publish' ? 'published' : 'updated');

        return redirect()->route('admin.services.index')->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Request $request, Service $service): RedirectResponse
    {
        $service->delete();
        $this->recordChange($service, $request, 'archived');

        return redirect()->route('admin.services.index')->with('status', 'Layanan diarsipkan.');
    }

    public function restore(Request $request, Service $service): RedirectResponse
    {
        $service->restore();
        $this->recordChange($service, $request, 'restored');

        return redirect()->route('admin.services.index')->with('status', 'Layanan dipulihkan.');
    }

    public function publicShow(string $slug): View
    {
        $service = Service::query()->where('is_visible', true)->where('slug', $slug)->firstOrFail();

        return view('seli.service-detail', ['service' => $service]);
    }

    /** @return array{name: string, slug: string, description: string, details?: ?string, icon?: ?string, image?: UploadedFile, action: string} */
    private function validatedData(Request $request, ?Service $service = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('services', 'slug')->ignore($service)],
            'description' => ['required', 'string', 'max:5000'],
            'details' => ['nullable', 'string', 'max:20000'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'extensions:jpeg,jpg,png,webp'],
            'action' => ['required', 'in:draft,publish'],
        ]);
    }

    private function recordChange(Service $service, Request $request, string $action): void
    {
        ContentChange::create([
            'content_type' => 'service',
            'content_id' => $service->id,
            'admin_id' => $request->user('admin')->id,
            'action' => $action,
            'changed_at' => now(),
        ]);
    }
}
