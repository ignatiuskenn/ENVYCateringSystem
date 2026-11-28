<?php

namespace App\Services;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuService
{
    public function createCategory(string $name): Category
    {
        $trimmed = trim($name);

        return Category::create([
            'name' => $trimmed,
            'slug' => Str::slug($trimmed),
            'status' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function createMenuItem(array $validated, UploadedFile $image): MenuItem
    {
        $imagePath = $image->store('menu-items', 'public');

        return MenuItem::create([
            'category_id' => $validated['category_id'],
            'name' => trim((string) $validated['name']),
            'description' => trim((string) $validated['description']),
            'capacity' => trim((string) $validated['capacity']),
            'price' => $validated['price'],
            'image_path' => $imagePath,
            'status' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function updateMenuItem(MenuItem $menuItem, array $validated, ?UploadedFile $image = null): MenuItem
    {
        $data = [
            'category_id' => $validated['category_id'],
            'name' => trim((string) $validated['name']),
            'description' => trim((string) $validated['description']),
            'capacity' => trim((string) $validated['capacity']),
            'price' => $validated['price'],
        ];

        if ($image !== null) {
            $oldPath = $menuItem->image_path;
            $data['image_path'] = $image->store('menu-items', 'public');

            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $menuItem->update($data);

        return $menuItem;
    }

    public function toggleAvailability(MenuItem $menuItem): void
    {
        $menuItem->update([
            'status' => ! $menuItem->status,
        ]);
    }

    public function deleteMenuItem(MenuItem $menuItem): void
    {
        $imagePath = $menuItem->image_path;

        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }

        $menuItem->delete();
    }
}
