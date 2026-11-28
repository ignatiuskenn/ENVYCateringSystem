<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\StoreMenuItemRequest;
use App\Http\Requests\Admin\UpdateMenuItemRequest;
use App\Models\MenuItem;
use App\Services\MenuService;
use Illuminate\Http\RedirectResponse;

class MenuController extends Controller
{
    public function __construct(
        private readonly MenuService $menuService
    ) {}

    public function storeCategory(StoreCategoryRequest $request): RedirectResponse
    {
        $this->menuService->createCategory((string) $request->validated('name'));

        return redirect('/admin?tab=menu')->with('success', 'New menu category created successfully.');
    }

    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $this->menuService->createMenuItem($request->validated(), $request->file('image'));

        return redirect('/admin?tab=menu')->with('success', 'Menu item added successfully.');
    }

    public function toggle(MenuItem $menuItem): RedirectResponse
    {
        $this->menuService->toggleAvailability($menuItem);

        return redirect('/admin?tab=menu');
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $this->menuService->updateMenuItem($menuItem, $request->validated(), $request->file('image'));

        return redirect('/admin?tab=menu')->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $this->menuService->deleteMenuItem($menuItem);

        return redirect('/admin?tab=menu')->with('success', 'Menu item removed successfully.');
    }
}
