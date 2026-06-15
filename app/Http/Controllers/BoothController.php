<?php

namespace App\Http\Controllers;

use App\Models\Booth;
use App\Models\Exhibition;
use Illuminate\Http\Request;

class BoothController extends Controller
{
    public function index()
    {
        $booths = Booth::with('exhibition')->latest()->paginate(10);

        return view('booths.index', compact('booths'));
    }

    public function create()
    {
        $exhibitions = Exhibition::orderBy('title')->get();

        return view('booths.create', compact('exhibitions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'exhibition_id' => 'required|exists:exhibitions,id',
            'booth_number' => 'required|string|max:50',
            'booth_type' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:available,reserved,occupied',
        ]);

        Booth::create($data);

        return redirect()->route('booths.index')->with('success', 'Booth berhasil ditambahkan.');
    }

    public function show(Booth $booth)
    {
        $booth->load('exhibition');

        return view('booths.show', compact('booth'));
    }

    public function edit(Booth $booth)
    {
        $exhibitions = Exhibition::orderBy('title')->get();

        return view('booths.edit', compact('booth', 'exhibitions'));
    }

    public function update(Request $request, Booth $booth)
    {
        $data = $request->validate([
            'exhibition_id' => 'required|exists:exhibitions,id',
            'booth_number' => 'required|string|max:50',
            'booth_type' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:available,reserved,occupied',
        ]);

        $booth->update($data);

        return redirect()->route('booths.index')->with('success', 'Booth berhasil diperbarui.');
    }

    public function destroy(Booth $booth)
    {
        $booth->delete();

        return redirect()->route('booths.index')->with('success', 'Booth berhasil dihapus.');
    }
}
