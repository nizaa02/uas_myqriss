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
            'description' => 'nullable|string|max:1000',
        ], [
            'business_id.required' => 'Silakan pilih bisnis.',
            'capital_name.required' => 'Nama modal wajib diisi.',
            'amount.required' => 'Jumlah modal wajib diisi.',
            'amount.numeric' => 'Jumlah modal harus berupa angka.',
            'amount.min' => 'Jumlah modal minimal Rp1.',
            'capital_date.required' => 'Tanggal modal wajib diisi.',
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
            'description' => 'nullable|string|max:1000',
        ], [
            'business_id.required' => 'Silakan pilih bisnis.',
            'capital_name.required' => 'Nama modal wajib diisi.',
            'amount.required' => 'Jumlah modal wajib diisi.',
            'amount.numeric' => 'Jumlah modal harus berupa angka.',
            'amount.min' => 'Jumlah modal minimal Rp1.',
            'capital_date.required' => 'Tanggal modal wajib diisi.',
            'description.max' => 'Keterangan tidak boleh lebih dari 1000 karakter.',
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
