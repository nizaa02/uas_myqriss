
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Modal Usaha</h2>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>
    </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <div class="card mb-4 p-3">
        <h4>Tambah Modal</h4>

        <form action="{{ route('capital.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama Usaha</label>
                <select name="business_id" class="form-control" required>
                    <option value="">Pilih Usaha</option>
                    @foreach ($businesses as $business)
                        <option value="{{ $business->id }}">
                            {{ $business->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Nama Modal</label>
                <input type="text" name="capital_name"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jumlah Modal (Rp)</label>
                <input type="number" name="amount"
                    class="form-control" min="1" step="0.01" required>
            </div>

            <div class="mb-3">
                <label>Tanggal Modal</label>
                <input type="date" name="capital_date"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="description"
                    class="form-control"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Modal
            </button>
        </form>
    </div>

    <div class="card p-3 mb-4">
        <h4>Total Modal</h4>
        <h3>Rp {{ number_format($totalCapital, 0, ',', '.') }}</h3>
    </div>

    <div class="card p-3 mb-4">
        <h4>Rekapitulasi Modal Per Bisnis</h4>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Bisnis</th>
                        <th>Total Modal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rekapModal as $businessId => $items)
                        <tr>
                            <td>
                                {{ $items->first()->business->name ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($items->sum('amount'), 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center">
                                Belum ada data modal.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-3">
        <h4>Riwayat Modal</h4>

        <form action="{{ route('capital.index') }}" method="GET" class="mb-3">

            <div class="row g-2">

                <div class="col-md-4">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama modal, bisnis, atau keterangan..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <select name="business_id" class="form-control">
                        <option value="">Semua Bisnis</option>
                        @foreach ($businesses as $business)
                            <option value="{{ $business->id }}"
                                {{ request('business_id') == $business->id ? 'selected' : '' }}>
                                {{ $business->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="date"
                        name="start_date"
                        class="form-control"
                        value="{{ request('start_date') }}">
                </div>

                <div class="col-md-2">
                    <input type="date"
                        name="end_date"
                        class="form-control"
                        value="{{ request('end_date') }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">
                        Cari / Filter
                    </button>

                    <a href="{{ route('capital.index') }}"
                        class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Usaha</th>
                        <th>Nama Modal</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($capitals as $capital)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $capital->business->name ?? '-' }}</td>
                            <td>{{ $capital->capital_name }}</td>
                            <td>
                                Rp {{ number_format($capital->amount, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $capital->capital_date->format('d-m-Y') }}
                            </td>
                            <td>{{ $capital->description ?? '-' }}</td>
                            <td>
                                <a href="{{ route('capital.edit', $capital->id) }}"
                                class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>

                                <form action="{{ route('capital.destroy', $capital->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data modal ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data modal.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
