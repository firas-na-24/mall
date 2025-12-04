<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Entity;
use App\Models\Item;
use App\Models\Marketing;

class DashboardController extends Controller
{
    public function index()
    {
        // Fetch all entities (stores/malls)
        $entities = Entity::all();

        // Fetch all items (categories/products)
        $items = Item::all();

        // Fetch only active ads
        $ads = Marketing::where('is_active', true)->get();

        // Pass them to the view
        return view('dashboard.index', compact('entities', 'items', 'ads'));
    }
}
