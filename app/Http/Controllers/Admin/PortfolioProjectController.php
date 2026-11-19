<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentChange;
use App\Models\PortfolioProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.portfolio.index', [
            'projects' => PortfolioProject::query()->latest()->paginate(15),
            'archivedProjects' => PortfolioProject::onlyTrashed()->latest('deleted_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.portfolio.form', ['project' => new PortfolioProject]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $action = $data['action'];
        $image = $data['image'] ?? null;
        unset($data['action'], $data['image']);
        $project = new PortfolioProject($data);
        $project->is_visible = $action === 'publish';
        $project->admin()->associate($request->user('admin'));
        if ($image) {
            $project->image_path = $image->store('portfolio', 'public');
        }
        $project->save();
        $this->recordChange($project, $request, 'created');

        return redirect()->route('admin.portfolio.index')->with('status', 'Referensi berhasil disimpan.');
    }

    public function edit(PortfolioProject $portfolioProject): View
    {
        return view('admin.portfolio.form', ['project' => $portfolioProject]);
    }

    public function update(Request $request, PortfolioProject $portfolioProject): RedirectResponse
    {
        $data = $this->validatedData($request, $portfolioProject);
        $action = $data['action'];
        $image = $data['image'] ?? null;
        unset($data['action'], $data['image']);
        $portfolioProject->fill($data);
        if ($portfolioProject->trashed()) {
            $portfolioProject->restore();
        }
        $portfolioProject->is_visible = $action === 'publish';
        $portfolioProject->admin()->associate($request->user('admin'));
        if ($image) {
            if ($portfolioProject->image_path) {
                Storage::disk('public')->delete($portfolioProject->image_path);
            }
            $portfolioProject->image_path = $image->store('portfolio', 'public');
        }
        $portfolioProject->save();
        $this->recordChange($portfolioProject, $request, $action === 'publish' ? 'published' : 'updated');

        return redirect()->route('admin.portfolio.index')->with('status', 'Referensi berhasil diperbarui.');
    }

    public function destroy(Request $request, PortfolioProject $portfolioProject): RedirectResponse
    {
        $portfolioProject->delete();
        $this->recordChange($portfolioProject, $request, 'archived');

        return redirect()->route('admin.portfolio.index')->with('status', 'Referensi diarsipkan.');
    }

    public function restore(Request $request, PortfolioProject $portfolioProject): RedirectResponse
    {
        $portfolioProject->restore();
        $this->recordChange($portfolioProject, $request, 'restored');

        return redirect()->route('admin.portfolio.index')->with('status', 'Referensi dipulihkan.');
    }

    public function publicShow(string $slug): View
    {
        $project = PortfolioProject::query()->where('is_visible', true)->where('slug', $slug)->firstOrFail();

        return view('seli.portfolio-detail', ['project' => $project]);
    }

    /** @return array{name: string, slug: string, summary: string, description?: ?string, category?: ?string, url?: ?string, image?: UploadedFile, action: string} */
    private function validatedData(Request $request, ?PortfolioProject $project = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('portfolio_projects', 'slug')->ignore($project)],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:20000'],
            'category' => ['nullable', 'string', 'max:100'],
            'url' => ['nullable', 'url:http,https', 'max:2048'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'extensions:jpeg,jpg,png,webp'],
            'action' => ['required', 'in:draft,publish'],
        ]);
    }

    private function recordChange(PortfolioProject $project, Request $request, string $action): void
    {
        ContentChange::create([
            'content_type' => 'portfolio',
            'content_id' => $project->id,
            'admin_id' => $request->user('admin')->id,
            'action' => $action,
            'changed_at' => now(),
        ]);
    }
}
