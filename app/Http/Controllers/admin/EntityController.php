<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Entity;

class EntityController extends Controller
{
    public function index()
    {
        $stores = Entity::where('entity_type', 'store')->get();
        return view('entities.index', compact('stores'));
    }

    public function create()
    {
        return view('entities.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'nullable|string',
            'floor_number' => 'nullable|integer',
            'slug' => 'nullable|string',
        ]);

        Entity::create([
            'entity_type' => 'store',
            'name' => $request->name,
            'phone' => $request->phone,
            'description' => $request->description,
            'floor_number' => $request->floor_number,
            'slug' => $request->slug,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.stores.index')->with('success', 'Store created.');
    }

    public function edit($id)
    {
        $store = Entity::findOrFail($id);
        return view('entities.form', compact('store'));
    }

    public function update(Request $request, $id)
    {
        $store = Entity::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'phone' => 'nullable|string',
            'floor_number' => 'nullable|integer',
            'slug' => 'nullable|string',
        ]);

        $store->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'description' => $request->description,
            'floor_number' => $request->floor_number,
            'slug' => $request->slug,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.stores.index')->with('success', 'Store updated.');
    }

    public function destroy($id)
    {
        $store = Entity::findOrFail($id);
        $store->delete();
        return redirect()->route('admin.stores.index')->with('success', 'Store deleted.');
    }
}
