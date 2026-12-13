@extends('layouts.app')
@section('title', 'Laporan - Myqriss')
@section('content')

<div class="dashboard-heading d-flex justify-content-between align-items-center">
    <div>
        <h4>Laporan Keuangan</h4>
        <p>Ringkasan keuangan usaha kamu.</p>
    </div>

    <a href="{{ route('reports.pdf', request()->query()) }}"
        class="btn btn-primary" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i>
        Cetak PDF
    </a>
</div>

<form action="{{ route('reports.index') }}" method="GET" class="card p-3 mb-4">
    <div class="row g-3 align-items-end">

        <div class="col-md-3">
            <label class="form-label">Periode Laporan</label>
            <select name="period" class="form-select" id="period">
                <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>
                    Harian
                </option>
                <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>
                    Mingguan
                </option>
                <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>
                    Bulanan
                </option>
                <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>
                    Rentang Tanggal
                </option>
            </select>
        </div>

        <div class="col-md-3" id="referenceDate">
            <label class="form-label">Tanggal Acuan</label>
            <input type="date"
                name="reference_date"
                class="form-control"
                value="{{ $referenceDate->format('Y-m-d') }}">
        </div>

        <div class="col-md-3 custom-date">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date"
                class="form-control"
                value="{{ request('start_date') }}">
        </div>

        <div class="col-md-3 custom-date">
            <label class="form-label">Sampai Tanggal</label>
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

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>

            <a href="{{ route('reports.index') }}"
                class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const period = document.getElementById('period');
        const referenceDate = document.getElementById('referenceDate');
        const customDates = document.querySelectorAll('.custom-date');

        function updatePeriod() {
            const isCustom = period.value === 'custom';

            referenceDate.style.display = isCustom ? 'none' : 'block';

            customDates.forEach(element => {
                element.style.display = isCustom ? 'block' : 'none';
            });
        }

        period.addEventListener('change', updatePeriod);
        updatePeriod();
    });
</script>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <h6>Total Pemasukan</h6>
            <h4>Rp{{ number_format($incomeTotal, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <h6>Total Pengeluaran</h6>
            <h4>Rp{{ number_format($expenseTotal, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <h6>Laba / Rugi</h6>
            <h4>Rp{{ number_format($profitLoss, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <h6>Total Modal</h6>
            <h4>Rp{{ number_format($totalCapital, 0, ',', '.') }}</h4>
        </div>
    </div>
</div>

{{-- Grafik Laporan --}}
<div class="row g-4 mt-2">

    {{-- Grafik Batang --}}
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h5 class="mb-3">Pemasukan & Pengeluaran</h5>
            <canvas id="incomeExpenseChart"></canvas>
        </div>
    </div>

    {{-- Grafik Garis --}}
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h5 class="mb-3">Perkembangan Laba / Rugi</h5>
            <canvas id="profitLossChart"></canvas>
        </div>
    </div>

</div>

<div class="card p-3 mt-4">
    <h5 class="mb-3">Riwayat Transaksi</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Transaksi</th>
                    <th>Bisnis</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                        <td>{{ $transaction->transaction_code }}</td>
                        <td>{{ $transaction->business->name ?? '-' }}</td>
                        <td>{{ $transaction->description }}</td>
                        <td>
                            @if ($transaction->type == 'income')
                                <span class="badge bg-success">Pemasukan</span>
                            @else
                                <span class="badge bg-danger">Pengeluaran</span>
                            @endif
                        </td>
                        <td>Rp{{ number_format($transaction->amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card p-3 mt-4">
    <h5 class="mb-3">Riwayat Modal</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Bisnis</th>
                    <th>Nama Modal</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($capitals as $capital)
                    <tr>
                        <td>
                            {{ \Carbon\Carbon::parse($capital->capital_date)->format('d/m/Y') }}
                        </td>
                        <td>{{ $capital->business->name ?? '-' }}</td>
                        <td>{{ $capital->capital_name }}</td>
                        <td>{{ $capital->description ?? '-' }}</td>
                        <td>
                            Rp{{ number_format($capital->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data modal.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const chartLabels = @json($chartLabels);
    const chartIncome = @json($chartIncome);
    const chartExpense = @json($chartExpense);
    const chartProfitLoss = @json($chartProfitLoss);

    // Grafik Batang Pemasukan dan Pengeluaran
    new Chart(document.getElementById('incomeExpenseChart'), {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: chartIncome,
                    backgroundColor: '#318BCB',
                    borderRadius: 6
                },
                {
                    label: 'Pengeluaran',
                    data: chartExpense,
                    backgroundColor: '#F28B82',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Grafik Garis Laba dan Rugi
    new Chart(document.getElementById('profitLossChart'), {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Laba / Rugi',
                data: chartProfitLoss,
                borderColor: '#318BCB',
                backgroundColor: 'rgba(49, 139, 203, 0.15)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection