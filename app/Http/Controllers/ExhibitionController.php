<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExhibitionController extends Controller
{
    public function index()
    {
        $exhibitions = Exhibition::latest()->paginate(10);

        return view('exhibitions.index', compact('exhibitions'));
    }

    public function create()
    {
        return view('exhibitions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'venue' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'banner' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,closed',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . time();

        Exhibition::create($data);

        return redirect()->route('exhibitions.index')->with('success', 'Exhibition berhasil ditambahkan.');
    }

    public function show(Exhibition $exhibition)
    {
        return view('exhibitions.show', compact('exhibition'));
    }

    public function edit(Exhibition $exhibition)
    {
        return view('exhibitions.edit', compact('exhibition'));
    }

    public function update(Request $request, Exhibition $exhibition)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'venue' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'banner' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,closed',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . time();

        $exhibition->update($data);

        return redirect()->route('exhibitions.index')->with('success', 'Exhibition berhasil diperbarui.');
    }

    public function destroy(Exhibition $exhibition)
    {
        $exhibition->delete();

        return redirect()->route('exhibitions.index')->with('success', 'Exhibition berhasil dihapus.');
    }
}
