@extends('template.admin')

@section('admin')
<div class="container-fluid py-4" style="margin-left: 220px; width: calc(100% - 220px); min-height: 100vh; background-color: #f5f7fa;">

    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-primary mb-0">Data Sampah Pengeluaran</h4>
        <a href="{{ route('admin.pengeluaran.index2') }}" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 16px; background: #ffffff;">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover text-center align-middle">
                    <thead class="table-primary text-dark">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 20%;">Nama Pengeluaran</th>
                            <th style="width: 15%;">Tanggal</th>
                            <th style="width: 15%;">Jumlah</th>
                            <th style="width: 25%;">Keterangan</th>
                            <th style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($expenTrash) > 0)
                            @foreach ($expenTrash as $index => $expen)
                                <tr style="transition: all 0.2s;">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $expen->title }}</td>
                                    <td>{{ \Carbon\Carbon::parse($expen->date)->format('d-m-Y') }}</td>
                                    <td>Rp {{ number_format($expen->amount, 0, ',', '.') }}</td>
                                    <td>{{ $expen->description ?? '-' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <form action="{{ route('admin.pengeluaran.restore', $expen->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-primary shadow-sm px-3 py-1">
                                                    Kembalikan
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.pengeluaran.delete_permanent', $expen['id']) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger shadow-sm px-3 py-1">
                                                   Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-info-circle me-2"></i> Belum ada data Pengeluaran
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
