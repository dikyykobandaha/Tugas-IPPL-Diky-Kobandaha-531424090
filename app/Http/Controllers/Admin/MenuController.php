<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    private const IMAGE_DIRECTORY = 'menus';

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->integer('category');
        $availability = (string) $request->query('availability', '');

        $menus = Menu::query()
            ->with('category')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%' . $search . '%'))
            ->when($categoryId > 0, fn ($query) => $query->where('category_id', $categoryId))
            ->when(
                array_key_exists($availability, Menu::AVAILABILITY_OPTIONS),
                fn ($query) => $query->where('availability', $availability)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.menus.index', [
            'menus' => $menus,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'filters' => [
                'search' => $search,
                'category' => $categoryId > 0 ? (string) $categoryId : '',
                'availability' => $availability,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.menus.create', [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->storeImage($request->file('image'));

        $menu = Menu::create($data);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu "' . $menu->name . '" berhasil ditambahkan.');
    }

    public function show(Menu $menu): View
    {
        $menu->load('category');

        return view('admin.menus.show', [
            'menu' => $menu,
        ]);
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', [
            'menu' => $menu,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->validated();
        $oldImage = $menu->image;

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        } else {
            unset($data['image']);
        }

        $menu->update($data);

        // Remove the replaced file so unused images do not pile up.
        if ($request->hasFile('image') && $oldImage) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu "' . $menu->name . '" berhasil diperbarui.');
    }

    public function updateAvailability(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'availability' => ['required', 'in:' . Menu::AVAILABILITY_AVAILABLE . ',' . Menu::AVAILABILITY_UNAVAILABLE],
        ], [
            'availability.required' => 'Status ketersediaan wajib dipilih.',
            'availability.in' => 'Status ketersediaan tidak valid.',
        ]);

        $menu->update(['availability' => $validated['availability']]);

        $label = Menu::AVAILABILITY_OPTIONS[$menu->availability];

        return back()->with('success', 'Status menu "' . $menu->name . '" diubah menjadi: ' . $label . '.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $name = $menu->name;
        $image = $menu->image;

        $menu->delete();

        if ($image) {
            $this->deleteImage($image);
        }

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu "' . $name . '" berhasil dihapus.');
    }

    /**
     * Save the uploaded photo on the public disk.
     */
    private function storeImage(?UploadedFile $file): ?string
    {
        if (! $file) {
            return null;
        }

        return $file->store(self::IMAGE_DIRECTORY, 'public');
    }

    private function deleteImage(string $path): void
    {
        // Only delete files inside the menu image directory.
        if (str_starts_with($path, self::IMAGE_DIRECTORY . '/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
