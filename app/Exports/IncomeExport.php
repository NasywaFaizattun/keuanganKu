<?php

namespace App\Exports;

use App\Models\Income;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class IncomeExport implements FromCollection, WithHeadings, WithMapping
{

    public function collection()
    {
        return Income::select('title', 'amount', 'date', 'description')->get();
    }

    public function map($income): array
    {
        return [
            $income->title,
            'Rp ' . number_format($income->amount, 0, ',', '.'),
            date('d-m-Y', strtotime($income->date)),
            $income->description ?? '-',
        ];
    }

    public function headings(): array
    {
        return [
            'Judul',
            'Nominal',
            'Tanggal',
            'Deskripsi',
        ];
    }
}
