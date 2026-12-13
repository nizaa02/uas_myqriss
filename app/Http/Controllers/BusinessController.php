<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index(Request $request)
    {
        $businesses = $request->user()
        ->businesses()
        ->latest()
        ->get();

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

        $request->user()->businesses()->create($validated);

        return redirect()->route('business.index')
            ->with('success', 'Usaha berhasil ditambahkan!');
    }
    public function edit(Request $request, Business $business)
    {
        $business = $request->user()
        ->businesses()
        ->findOrFail($business->id);
        
        return view('business.edit', compact('business'));
    }
    public function update(Request $request, Business $business)
    {
        $business = $request->user()
        ->businesses()
        ->findOrFail($business->id);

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
    public function destroy(Request $request, Business $business)
    {
        $business = $request->user()
        ->businesses()
        ->findOrFail($business->id);


        $business->delete();

        return redirect()->route('business.index')
            ->with('success', 'Usaha berhasil dihapus!');
    }
    public function show(Request $request, Business $business)
    {
        $business = $request->user()
        ->businesses()
        ->findOrFail($business->id);

        return view('business.show', compact('business'));
    }
}
