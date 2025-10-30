@extends('template.app')

@section('content')
<div class="container-fluid py-4 mt-5">

    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
        <h4 class="fw-bold text-primary mb-0">Daftar Pengeluaran</h4>
        <a href="{{ route('pengeluaran.create') }}" class="btn btn-primary shadow-sm rounded-pill px-4">
            + Tambah Pengeluaran
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-primary text-dark">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 20%">Nama Pengeluaran</th>
                        <th style="width: 15%">Tanggal</th>
                        <th style="width: 15%">Jumlah</th>
                        <th style="width: 25%">Keterangan</th>
                        <th style="width: 10%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($expens as $index => $expen)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $expen->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($expen->date)->format('d-m-Y') }}</td>
                            <td>Rp {{ number_format($expen->amount, 0, ',', '.') }}</td>
                            <td>{{ $expen->description ?? '-' }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('pengeluaran.edit', $expen->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Edit
                                    </a>
                                    <form action="{{ route('pengeluaran.delete', $expen->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data pengeluaran
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
