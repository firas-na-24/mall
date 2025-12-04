<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'item_type' => 'required|in:category,product',
        ]);

        Item::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'item_type' => $request->item_type,
            'parent_id' => $request->parent_id,
            'store_id' => $request->store_id,
            'price' => $request->price,
            'color' => $request->color,
            'image_url' => $request->image_url,
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Item created.');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        return view('items.form', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'item_type' => 'required|in:category,product',
        ]);

        $item->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'item_type' => $request->item_type,
            'parent_id' => $request->parent_id,
            'store_id' => $request->store_id,
            'price' => $request->price,
            'color' => $request->color,
            'image_url' => $request->image_url,
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Item updated.');
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return redirect()->route('admin.items.index')->with('success', 'Item deleted.');
    }
}
