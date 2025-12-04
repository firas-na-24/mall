<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Marketing;

class MarketingController extends Controller
{
    public function index()
    {
        $ads = Marketing::with('item')->get();
        return view('marketing.index', compact('ads'));
    }

    public function create()
    {
        return view('marketing.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
        ]);

        Marketing::create([
            'title' => $request->title,
            'image_url' => $request->image_url,
            'redirect_url' => $request->redirect_url,
            'position' => $request->position,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'linked_item_id' => $request->linked_item_id,
        ]);

        return redirect()->route('admin.ads.index')->with('success', 'Ad created.');
    }

    public function edit($id)
    {
        $ad = Marketing::findOrFail($id);
        return view('marketing.form', compact('ad'));
    }

    public function update(Request $request, $id)
    {
        $ad = Marketing::findOrFail($id);

        $request->validate([
            'title' => 'required|string',
        ]);

        $ad->update([
            'title' => $request->title,
            'image_url' => $request->image_url,
            'redirect_url' => $request->redirect_url,
            'position' => $request->position,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'linked_item_id' => $request->linked_item_id,
        ]);

        return redirect()->route('admin.ads.index')->with('success', 'Ad updated.');
    }

    public function destroy($id)
    {
        $ad = Marketing::findOrFail($id);
        $ad->delete();
        return redirect()->route('admin.ads.index')->with('success', 'Ad deleted.');
    }
}
