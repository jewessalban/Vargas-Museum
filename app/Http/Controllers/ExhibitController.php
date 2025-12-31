<?php

namespace App\Http\Controllers;

use App\Models\Exhibit;
use Illuminate\Http\Request;

class ExhibitController extends Controller
{
    public function index()
    {
        $exhibits = Exhibit::all();
        return view('exhibits.index', compact('exhibits'));
    }

    public function create()
    {
        return view('exhibits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
        ]);

        Exhibit::create($request->all());

        return redirect()->route('exhibits.index')
            ->with('success', 'Exhibit created successfully.');
    }

    public function show(Exhibit $exhibit)
    {
        return view('exhibits.show', compact('exhibit'));
    }

    public function edit(Exhibit $exhibit)
    {
        return view('exhibits.edit', compact('exhibit'));
    }

    public function update(Request $request, Exhibit $exhibit)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
        ]);

        $exhibit->update($request->all());

        return redirect()->route('exhibits.index')
            ->with('success', 'Exhibit updated successfully.');
    }

    public function destroy(Exhibit $exhibit)
    {
        $exhibit->delete();

        return redirect()->route('exhibits.index')
            ->with('success', 'Exhibit deleted successfully.');
    }
}
