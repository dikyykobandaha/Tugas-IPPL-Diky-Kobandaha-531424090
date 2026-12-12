<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'menus' => Menu::count(),
            'categories' => Category::count(),
            'available' => Menu::available()->count(),
            'unavailable' => Menu::where('availability', Menu::AVAILABILITY_UNAVAILABLE)->count(),
        ];

        $latestMenus = Menu::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestMenus' => $latestMenus,
        ]);
    }
}
