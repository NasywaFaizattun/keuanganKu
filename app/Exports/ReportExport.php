<?php

namespace App\Exports;

use App\Models\Income;
use App\Models\Expen;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReportExport implements FromCollection, WithHeadings, WithMapping
{

    public function collection()
    {
        $income = Income::all()->map(function ($item) {
            $item->type = 'Pemasukan';
            return $item;
        });

        $expen = Expen::all()->map(function ($item) {
            $item->type = 'Pengeluaran';
            return $item;
        });

        return $income->concat($expen)->sortByDesc('date')->values();
    }

    public function map($row): array
    {
        return [
            $row->type ?? '-',
            $row->title ?? '-',
            'Rp ' . number_format($row->amount ?? 0, 0, ',', '.'),
            $row->date ? date('d-m-Y', strtotime($row->date)) : '-',
            $row->description ?? '-',
        ];
    }

    public function headings(): array
    {
        return [
            'Tipe',
            'Judul',
            'Nominal',
            'Tanggal',
            'Keterangan',
        ];
    }
}
