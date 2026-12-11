<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use App\Models\Business;
use Illuminate\Http\Request;

class CapitalController extends Controller
{
    public function index()
    {
        $capitals = Capital::with('business')
            ->latest('capital_date')
            ->get();

        $businesses = Business::all();

        $totalCapital = Capital::sum('amount');

        $rekapModal = $capitals->groupBy('business_id');

        return view('capital.index', compact(
            'capitals',
            'businesses',
            'totalCapital',
            'rekapModal'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'capital_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'capital_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Capital::create($request->all());

        return redirect()
            ->route('capital.index')
            ->with('success', 'Modal berhasil ditambahkan!');
    }

    public function edit(Capital $capital)
    {
        $businesses = Business::all();

        return view('capital.edit', compact(
            'capital',
            'businesses'
        ));
    }

    public function update(Request $request, Capital $capital)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'capital_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'capital_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $capital->update($request->only([
            'business_id',
            'capital_name',
            'amount',
            'capital_date',
            'description',
        ]));

        return redirect()
            ->route('capital.index')
            ->with('success', 'Data modal berhasil diperbarui!');
    }

    public function destroy(Capital $capital)
    {
        $capital->delete();

        return redirect()
            ->route('capital.index')
            ->with('success', 'Data modal berhasil dihapus!');
    }
}
