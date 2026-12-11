<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessQris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class QrisController extends Controller
{
    public function index()
    {
        $businesses = Business::with('qris')->get();

        return view('qris.index', [
            'businesses' => $businesses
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
    public function edit(BusinessQris $qris)
    {
        $qris->load('business');
        return view('qris.edit', compact('qris'));
    }
    public function update(Request $request, BusinessQris $qris)
    {
        $request->validate([
            'qris_name' => 'required|string|max:255',
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $data = [
            'qris_name' => $request->qris_name,
        ];
        if ($request->hasFile('qris_image')) {
            $oldImage = $qris->qris_image;

            $path = $request->file('qris_image')
                ->store('qris', 'public');
            
            $data['qris_image'] = $path;

            Storage::disk('public')->delete($oldImage);
        }
        $qris->update($data);

        return redirect()
            ->route('qris.index')
            ->with('success', 'QRISS berhasil diperbarui!');
    }
    public function download(BusinessQris $qris)
    {
        $qris->load('business');

        $pdf = Pdf::loadView('qris.print', compact('qris'))
            ->setPaper('a5', 'portrait');
        
        $fileName = 'QRIS-' . $qris->business->name . '.pdf';
        return view('qris.print', compact('qris'));
    }
}
