<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Public digital menu page. No login needed.
     */
    public function index(Request $request): View
    {
        // Optional category filter: /menu?category=3
        $selectedCategory = null;
        $categoryId = $request->integer('category');

        if ($categoryId > 0) {
            $selectedCategory = Category::find($categoryId);
        }

        $categories = Category::query()
            ->when($selectedCategory, fn ($query) => $query->whereKey($selectedCategory->id))
            ->with(['menus' => fn ($query) => $query->orderBy('name')])
            ->orderBy('id')
            ->get();

        return view('menu.index', [
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'allCategories' => Category::orderBy('id')->get(['id', 'name']),
        ]);
    }
}
