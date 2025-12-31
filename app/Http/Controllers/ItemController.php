<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Exhibit;
use App\Models\Creator;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('creator', 'exhibit');

        if ($request->filled('search')) {
            $search = $request->search;

        $query->where('title', 'like', "%{$search}%")
              ->orWhereHas('creator', function ($q) use ($search) {
                  $q->where('name', 'like', "%{$search}%");
              });
    }

        if ($request->filled('exhibit_id')) {
            $query->where('exhibit_id', $request->exhibit_id);
    }

        $items = $query->get();
        $exhibits = Exhibit::all(); // for dropdown

        return view('items.index', compact('items', 'exhibits'));
    }

    public function create()
    {
        $exhibits = Exhibit::all();
        return view('items.create', compact('exhibits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'creator_name' => 'required|string|max:255',
            'exhibit_id' => 'required|exists:exhibits,id',
            'description' => 'nullable|string',
        ]);

        $creator = Creator::firstOrCreate([
            'name' => $request->creator_name
        ]);

        $item = Item::create([
            'title' => $request->title,
            'creator_id' => $creator->id,
            'exhibit_id' => $request->exhibit_id,
            'description' => $request->description,
        ]);

        return redirect()->route('items.index')->with('success', 'Item added successfully.');
    }

   
    public function show(Item $item)
    {
        $item->load('creator', 'exhibit');
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $exhibits = Exhibit::all();
        return view('items.edit', compact('item', 'exhibits'));
    }


    public function update(Request $request, Item $item)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'creator_name' => 'required|string|max:255',
            'exhibit_id' => 'required|exists:exhibits,id',
            'description' => 'nullable|string',
        ]);

        $creator = Creator::firstOrCreate([
            'name' => $request->creator_name
        ]);

        $item->update([
            'title' => $request->title,
            'creator_id' => $creator->id,
            'exhibit_id' => $request->exhibit_id,
            'description' => $request->description,
        ]);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }
}
