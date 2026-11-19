<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()->with(['changes' => fn ($query) => $query->latest('changed_at'), 'changes.admin'])->latest()->paginate(15),
            'archivedProducts' => Product::onlyTrashed()->latest('deleted_at')->get(),
        ]);
    }

    public function publicShow(string $slug): View
    {
        $product = Product::query()->where('is_visible', true)->where('slug', $slug)->firstOrFail();

        return view('seli.product-detail', ['product' => $product]);
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $action = $validated['action'];
        $image = $validated['image'] ?? null;
        unset($validated['action'], $validated['image']);

        $product = new Product($validated);
        $product->is_visible = $action === 'publish';
        $product->admin()->associate($request->user('admin'));

        if ($image) {
            $product->image_path = $image->store('products', 'public');
        }

        $product->save();
        $this->recordChange($product, $request->user('admin'), 'created');

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil disimpan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', ['product' => $product]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validatedData($request, $product);
        $action = $validated['action'];
        $image = $validated['image'] ?? null;
        unset($validated['action'], $validated['image']);

        $product->fill($validated);
        if ($product->trashed()) {
            $product->restore();
        }
        $product->is_visible = $action === 'publish';
        $product->admin()->associate($request->user('admin'));

        if ($image) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }

            $product->image_path = $image->store('products', 'public');
        }

        $product->save();
        $this->recordChange($product, $request->user('admin'), $action === 'publish' ? 'published' : 'updated');

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $product->delete();
        $this->recordChange($product, $request->user('admin'), 'archived');

        return redirect()->route('admin.products.index')->with('status', 'Produk diarsipkan.');
    }

    public function restore(Request $request, Product $product): RedirectResponse
    {
        $product->restore();
        $this->recordChange($product, $request->user('admin'), 'restored');

        return redirect()->route('admin.products.index')->with('status', 'Produk dipulihkan.');
    }

    /**
     * @return array{name: string, slug: string, description: string, category?: ?string, detail_url?: ?string, price?: ?string, image?: UploadedFile, action: string}
     */
    private function validatedData(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', Rule::unique('products', 'slug')->ignore($product)],
            'description' => ['required', 'string', 'max:10000'],
            'category' => ['nullable', 'string', 'max:100'],
            'detail_url' => ['nullable', 'url:http,https', 'max:2048'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'extensions:jpeg,jpg,png,webp'],
            'action' => ['required', 'in:draft,publish'],
        ]);
    }

    private function recordChange(Product $product, Admin $admin, string $action): void
    {
        $product->changes()->create([
            'admin_id' => $admin->id,
            'action' => $action,
            'changed_at' => now(),
        ]);
    }
}
