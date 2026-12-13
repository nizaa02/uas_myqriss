<?php

namespace App\Exports;

use App\Models\Capital;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CapitalExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        // Jika user_id tidak tersedia, jangan ekspor data.
        if (empty($this->filters['user_id'])) {
            return collect();
        }

        $query = Capital::with('business')
            ->whereHas('business', function ($business) {
                $business->where(
                    'user_id',
                    $this->filters['user_id']
                );
            });

        if (!empty($this->filters['start_date'])) {
            $query->whereDate(
                'capital_date',
                '>=',
                $this->filters['start_date']
            );
        }

        if (!empty($this->filters['end_date'])) {
            $query->whereDate(
                'capital_date',
                '<=',
                $this->filters['end_date']
            );
        }

        if (!empty($this->filters['business_id'])) {
            $query->where(
                'business_id',
                $this->filters['business_id']
            );
        }

        return $query->latest('capital_date')->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Bisnis',
            'Keterangan',
            'Jumlah Modal'
        ];
    }

    public function map($capital): array
    {
        return [
            $capital->capital_date,
            $capital->business->name ?? '-',
            $capital->description,
            $capital->amount
        ];
    }
}
