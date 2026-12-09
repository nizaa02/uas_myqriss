<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessQris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QrisController extends Controller
{
    public function index()
    {
        $business = Business::with('qris')->get();
        return view('qris.index', compact('businesses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'qris_name' => 'required|string|max:255',
            'qris_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $business = Business::findOrFail($request->business_id);

        $path = $request->file('qris_image')
        ->store('qris', 'public');

        $qris = BusinessQris::updateOrCreate(
            ['business_id' => $business->id],
            [
                'qris_name' => $request->qris_name,
                'qris_image' => $path,
                'is_active' => true,
            ]
        );

        return redirect()
        ->route('qris.index')
        ->with('success', 'QRIS berhasil disimpan!');
    }
}
