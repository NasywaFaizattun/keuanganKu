<?php

namespace App\Exports;

use App\Models\Tabungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TabunganExport implements FromCollection, WithHeadings, WithMapping
{

    public function collection()
    {
        return Tabungan::select('title', 'target', 'jumlah', 'created_at', 'description')->get();
    }

    public function map($tabungan): array
    {
        return [
            $tabungan->title,
            'Rp ' . number_format($tabungan->target, 0, ',', '.'),
            'Rp ' . number_format($tabungan->jumlah, 0, ',', '.'),
            date('d-m-Y', strtotime($tabungan->created_at)),
            $tabungan->description ?? '-',
        ];
    }
    
    public function headings(): array
    {
        return [
            'Judul Tabungan',
            'Target Tabungan',
            'Total Terkumpul',
            'Tanggal Dibuat',
            'Deskripsi',
        ];
    }
}
