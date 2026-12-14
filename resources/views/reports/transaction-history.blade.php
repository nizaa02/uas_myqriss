@extends('layouts.app')
@section('title', 'Riwayat Transaksi - Myqriss')
@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Riwayat Transaksi</h4>
            <p class="text-muted">
                Daftar seluruh pemasukan dan pengeluaran usaha.
            </p>
        </div>

        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary">
            Kembali ke Laporan
        </a>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('reports.transactions') }}" method="GET">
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

                        <a href="{{ route('reports.transactions') }}"
                            class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="mb-0">Data Transaksi</h5>

                <div class="d-flex gap-2 flex-wrap">

                    <a href="{{ route('reports.transactions.pdf', request()->query()) }}"
                        class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i>
                        Download PDF
                    </a>

                    <a href="{{ route('reports.transactions.excel', request()->query()) }}"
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
                            <th>Jenis</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>
                                    {{ $transactions->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $transaction->business->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaction->description }}
                                </td>

                                <td>
                                    @if ($transaction->type == 'income')
                                        <span class="badge bg-success">Pemasukan</span>
                                    @else
                                        <span class="badge bg-danger">Pengeluaran</span>
                                    @endif
                                </td>

                                <td>
                                    Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Informasi Jumlah Data --}}
            @if ($transactions->total() > 0)
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                    <small class="text-muted">
                        Menampilkan
                        {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }}
                        dari {{ $transactions->total() }} transaksi
                    </small>

                    {{-- Pagination Bahasa Indonesia --}}
                    <div class="d-flex align-items-center gap-2">

                        @if ($transactions->onFirstPage())
                            <span class="btn btn-outline-secondary btn-sm disabled">
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $transactions->previousPageUrl() }}"
                                class="btn btn-outline-primary btn-sm">
                                Sebelumnya
                            </a>
                        @endif

                        <span class="small text-muted">
                            Halaman {{ $transactions->currentPage() }}
                            dari {{ $transactions->lastPage() }}
                        </span>

                        @if ($transactions->hasMorePages())
                            <a href="{{ $transactions->nextPageUrl() }}"
                                class="btn btn-outline-primary btn-sm">
                                Selanjutnya
                            </a>
                        @else
                            <span class="btn btn-outline-secondary btn-sm disabled">
                                Selanjutnya
                            </span>
                        @endif

                    </div>
                </div>
            @endif

        </div>
    </div>

</div>

@endsection
