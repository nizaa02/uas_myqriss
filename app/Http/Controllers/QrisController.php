<?php

namespace App\Http\Controllers;

use App\Models\BusinessQris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Validation\Rule;

class QrisController extends Controller
{
    public function index(Request $request)
    {
        $businesses = $request->user()
            ->businesses()
            ->get();
        
        foreach ($businesses as $business) {
            $business->qris()->firstOrCreate(
                ['business_id' => $business->id],
                [
                    'qris_name' => 'QR Pembayaran ' . $business->name,
                    'is_active' => true,
                ]
            );
        }

        $businesses = $request->user()
            ->businesses()
            ->with('qris')
            ->get();

        return view('qris.index', compact('businesses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_id' => [
                'required',
                Rule::exists('businesses', 'id')
                    ->where('user_id', $request->user()->id),
            ],
            'qris_name' => 'required|string|max:255',
            'qris_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $business = $request->user()
            ->businesses()
            ->findOrFail($validated['business_id']);

        $oldQris = $business->qris;

        $path = $request->file('qris_image')
            ->store('qris', 'public');

        $business->qris()->updateOrCreate(
            ['business_id' => $business->id],
            [
                'qris_name' => $validated['qris_name'],
                'qris_image' => $path,
                'is_active' => true,
            ]
        );

        if ($oldQris && $oldQris->qris_image !== $path) {
            Storage::disk('public')->delete($oldQris->qris_image);
        }

        return redirect()
            ->route('qris.index')
            ->with('success', 'QRIS berhasil disimpan!');
    }

    public function edit(Request $request, BusinessQris $qris)
    {
        $this->authorizeQris($request, $qris);

        $qris->load('business');

        return view('qris.edit', compact('qris'));
    }

    public function update(Request $request, BusinessQris $qris)
    {
        $this->authorizeQris($request, $qris);

        $validated = $request->validate([
            'qris_name' => 'required|string|max:255',
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'qris_name' => $validated['qris_name'],
        ];

        if ($request->hasFile('qris_image')) {
            $oldImage = $qris->qris_image;

            $path = $request->file('qris_image')
                ->store('qris', 'public');

            $data['qris_image'] = $path;

            $qris->update($data);

            Storage::disk('public')->delete($oldImage);
        } else {
            $qris->update($data);
        }

        return redirect()
            ->route('qris.index')
            ->with('success', 'QRIS berhasil diperbarui!');
    }

    public function download(Request $request, BusinessQris $qris)
    {
        $this->authorizeQris($request, $qris);

        $qris->load('business');

        $imagePath = Storage::disk('public')
            ->path($qris->qris_image);

        if (!file_exists($imagePath)) {
            return redirect()
                ->route('qris.index')
                ->with('error', 'File gambar QRIS tidak ditemukan!');
        }

        $imageData = base64_encode(file_get_contents($imagePath));
        $mimeType = mime_content_type($imagePath);
        $image = 'data:' . $mimeType . ';base64,' . $imageData;

        $pdf = Pdf::loadView('qris.print', compact(
            'qris',
            'image'
        ))->setPaper('a5', 'portrait');

        $fileName = 'QRIS-' . $qris->business->name . '.pdf';

        return $pdf->download($fileName);
    }

    private function authorizeQris(
        Request $request,
        BusinessQris $qris
    ) {
        abort_unless(
            $request->user()
                ->businesses()
                ->whereKey($qris->business_id)
                ->exists(),
            403,
            'Kamu tidak memiliki akses ke QRIS ini.'
        );
    }
}
