<?php

namespace App\Http\Controllers;

use App\Models\Exhibitor;
use Illuminate\Http\Request;

class ExhibitorController extends Controller
{
    public function index()
    {
        $exhibitors = Exhibitor::latest()->paginate(10);

        return view('exhibitors.index', compact('exhibitors'));
    }

    public function create()
    {
        return view('exhibitors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:50',
            'pic_name' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'company_profile' => 'nullable|string',
        ]);

        Exhibitor::create($data);

        return redirect()->route('exhibitors.index')->with('success', 'Exhibitor berhasil ditambahkan.');
    }

    public function show(Exhibitor $exhibitor)
    {
        return view('exhibitors.show', compact('exhibitor'));
    }

    public function edit(Exhibitor $exhibitor)
    {
        return view('exhibitors.edit', compact('exhibitor'));
    }

    public function update(Request $request, Exhibitor $exhibitor)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:50',
            'pic_name' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'company_profile' => 'nullable|string',
        ]);

        $exhibitor->update($data);

        return redirect()->route('exhibitors.index')->with('success', 'Exhibitor berhasil diperbarui.');
    }

    public function destroy(Exhibitor $exhibitor)
    {
        $exhibitor->delete();

        return redirect()->route('exhibitors.index')->with('success', 'Exhibitor berhasil dihapus.');
    }
}
