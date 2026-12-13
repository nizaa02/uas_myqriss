<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CapitalController extends Controller
{
    public function index(Request $request)
    {
        $businessIds = $request->user()
            ->businesses()
            ->select('businesses.id');

        $query = Capital::with('business')
            ->whereIn('business_id', $businessIds)
            ->latest('capital_date');

        // Pencarian modal
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('capital_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('business', function ($b) use ($search) {
                        $b->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter bisnis
        if ($request->filled('business_id')) {
            $query->where('business_id', $request->business_id);
        }

        // Filter tanggal awal
        if ($request->filled('start_date')) {
            $query->whereDate('capital_date', '>=', $request->start_date);
        }

        // Filter tanggal akhir
        if ($request->filled('end_date')) {
            $query->whereDate('capital_date', '<=', $request->end_date);
        }

        $capitals = $query->get();

        // Hanya bisnis milik pengguna login
        $businesses = $request->user()
            ->businesses()
            ->get();

        // Total modal milik pengguna login
        $totalCapital = Capital::whereIn('business_id', $businessIds)
            ->sum('amount');

        // Rekap modal per bisnis
        $rekapModal = Capital::with('business')
            ->whereIn('business_id', $businessIds)
            ->get()
            ->groupBy('business_id');

        return view('capital.index', compact(
            'capitals',
            'businesses',
            'totalCapital',
            'rekapModal'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_id' => [
                'required',
                Rule::exists('businesses', 'id')
                    ->where('user_id', $request->user()->id),
            ],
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

        Capital::create($validated);

        return redirect()
            ->route('capital.index')
            ->with('success', 'Modal berhasil ditambahkan!');
    }

    public function edit(Request $request, Capital $capital)
    {
        $this->authorizeCapital($request, $capital);

        $businesses = $request->user()
            ->businesses()
            ->get();

        return view('capital.edit', compact(
            'capital',
            'businesses'
        ));
    }

    public function update(Request $request, Capital $capital)
    {
        $this->authorizeCapital($request, $capital);

        $validated = $request->validate([
            'business_id' => [
                'required',
                Rule::exists('businesses', 'id')
                    ->where('user_id', $request->user()->id),
            ],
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

        $capital->update($validated);

        return redirect()
            ->route('capital.index')
            ->with('success', 'Data modal berhasil diperbarui!');
    }

    public function destroy(Request $request, Capital $capital)
    {
        $this->authorizeCapital($request, $capital);

        $capital->delete();

        return redirect()
            ->route('capital.index')
            ->with('success', 'Data modal berhasil dihapus!');
    }

    private function authorizeCapital(
        Request $request,
        Capital $capital
    ) {
        abort_unless(
            $request->user()
                ->businesses()
                ->whereKey($capital->business_id)
                ->exists(),
            403,
            'Kamu tidak memiliki akses ke data modal ini.'
        );
    }
}
