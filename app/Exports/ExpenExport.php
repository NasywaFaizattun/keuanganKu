<?php

namespace App\Exports;

use App\Models\Expen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExpenExport implements FromCollection, WithHeadings, WithMapping
{

    public function collection()
    {
        return Expen::select('title', 'amount', 'date', 'description')->get();
    }

    public function map($expen): array
    {
        return [
            $expen->title,
            'Rp ' . number_format($expen->amount, 0, ',', '.'),
            date('d-m-Y', strtotime($expen->date)),
            $expen->description ?? '-',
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
