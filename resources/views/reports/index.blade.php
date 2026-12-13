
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
                <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Harian</option>
                <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>Rentang Tanggal</option>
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

{{-- Ringkasan Keuangan --}}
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

    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h5 class="mb-3">Pemasukan & Pengeluaran</h5>
            <canvas id="incomeExpenseChart"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h5 class="mb-3">Perkembangan Laba / Rugi</h5>
            <canvas id="profitLossChart"></canvas>
        </div>
    </div>

</div>

{{-- Tombol Riwayat --}}
<div class="row g-3 mt-4">
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h5 class="mb-2">Riwayat Transaksi</h5>
            <p class="text-muted">
                Lihat seluruh catatan pemasukan dan pengeluaran usaha.
            </p>

            <a href="{{ route('reports.transactions') }}"
                class="btn btn-outline-primary w-100 mt-auto">
                <i class="bi bi-clock-history"></i>
                Lihat Riwayat Transaksi
            </a>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h5 class="mb-2">Riwayat Modal</h5>
            <p class="text-muted">
                Lihat seluruh catatan modal usaha.
            </p>

            <a href="{{ route('reports.capitals') }}"
                class="btn btn-outline-primary w-100 mt-auto">
                <i class="bi bi-wallet2"></i>
                Lihat Riwayat Modal
            </a>
        </div>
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
