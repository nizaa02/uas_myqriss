@extends('layouts.app')
@section('title', 'Riwayat Modal - Myqriss')
@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Riwayat Modal</h4>
            <p class="text-muted">
                Daftar seluruh penambahan modal usaha.
            </p>
        </div>

        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary">
            Kembali ke Laporan
        </a>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('reports.capitals') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" name="start_date"
                            class="form-control"
                            value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="end_date"
                            class="form-control"
                            value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Pilih Bisnis</label>
                        <select name="business_id" class="form-select">
                            <option value="">Semua Bisnis</option>
                            @foreach ($businesses as $business)
                                <option value="{{ $business->id }}"
                                    {{ request('business_id') == $business->id ? 'selected' : '' }}>
                                    {{ $business->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <a href="{{ route('reports.capitals') }}"
                            class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Modal --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="mb-0">Data Riwayat Modal</h5>

                <div class="d-flex gap-2 flex-wrap">

                    <a href="{{ route('reports.capitals.pdf', request()->query()) }}"
                        class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i>
                        Download PDF
                    </a>

                    <a href="{{ route('reports.capitals.excel', request()->query()) }}"
                        class="btn btn-success">
                        <i class="bi bi-file-earmark-excel"></i>
                        Download Excel
                    </a>

                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Bisnis</th>
                            <th>Keterangan</th>
                            <th>Jumlah Modal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($capitals as $capital)
                            <tr>
                                <td>
                                    {{ $capitals->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($capital->capital_date)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $capital->business->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $capital->description ?? '-' }}
                                </td>

                                <td>
                                    Rp{{ number_format($capital->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data modal.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $capitals->withQueryString()->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
