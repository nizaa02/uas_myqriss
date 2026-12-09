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

        return view('qris.index', [
            'businesses' => $business
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'qris_name' => 'required|string|max:255',
            'qris_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $business = Business::findOrFail($request->business_id);

        $oldQris =  $business->qris;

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

        if ($oldQris && $oldQris->qris_image !== $path) {
            Storage::disk('public')->delete($oldQris->qris_image);
        }

        return redirect()
        ->route('qris.index')
        ->with('success', 'QRISS berhasil disimpan!');
    }
    
}