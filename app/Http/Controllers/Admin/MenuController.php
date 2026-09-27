<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([

            'category_id' => 'required',

            'name' => 'required',

            'description' => 'required',

            'capacity' => 'required',

            'price' => 'required',

            'image' => 'required|image'

        ]);

        $image = $request
            ->file('image')
            ->store(
                'menu-items',
                'public'
            );

        MenuItem::create([

            'category_id' =>
                $request->category_id,

            'name' =>
                $request->name,

            'description' =>
                $request->description,

            'capacity' =>
                $request->capacity,

            'price' =>
                $request->price,

            'image_path' =>
                $image,

            'status' => true

        ]);

        return redirect('/admin?tab=menu');
    }

    public function toggle(MenuItem $menuItem)
    {
        $menuItem->update([

            'status' =>
                !$menuItem->status

        ]);

        return redirect('/admin?tab=menu');
    }

    public function update(
        Request $request,
        MenuItem $menuItem
    )
    {
        $request->validate([

            'category_id' => 'required',
            'name' => 'required',
            'description' => 'required',
            'capacity' => 'required',
            'price' => 'required'

        ]);

        $data = [

            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'price' => $request->price,

        ];

        if($request->hasFile('image'))
        {
            $data['image_path'] =
                $request
                    ->file('image')
                    ->store(
                        'menu-items',
                        'public'
                    );
        }

        $menuItem->update($data);

        return redirect('/admin?tab=menu');
    }

    public function destroy(
        MenuItem $menuItem
    )
    {
        $menuItem->delete();

        return redirect('/admin?tab=menu');
    }
}