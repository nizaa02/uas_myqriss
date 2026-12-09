<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index()
    {
        $businesses = Business::latest()->get();
        return view('business.index', compact('businesses'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Business::create($validated);

        return redirect()->route('business.index')
            ->with('success', 'Usaha berhasil ditambahkan!');
    }
    public function edit(Business $business)
    {
        return view('business.edit', compact('business'));
    }
    public function update(Request $request, Business $business)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);
        $business->update($validated);
        return redirect()->route('business.index')
            ->with('success', 'Usaha berhasil diperbarui!');
    }
    public function destroy(Business $business)
    {
        $business->delete();

        return redirect()->route('business.index')
            ->with('success', 'Usaha berhasil dihapus!');
    }
    public function show(Business $business)
    {
        return view('business.show', compact('business'));
    }
}
