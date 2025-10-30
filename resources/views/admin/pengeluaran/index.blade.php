@extends('template.admin')

@section('admin')
<div class="container-fluid py-4" style="margin-left: 220px; width: calc(100% - 220px); min-height: 100vh; background-color: #f5f7fa;">

    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <h3 class="mb-4 text-center fw-bold text-primary">Pengeluaran</h3>
    <form action="{{ route('admin.pengeluaran.index2') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search_user" class="form-control me-2" placeholder="Cari user..." value="{{ request('search_user') }}">
            <button type="submit" class="btn btn-primary ">Cari</button>
        </div>
    </form>

    <div class="card shadow-sm border-0"
         style="border-radius: 16px; overflow: hidden; background: #ffffff;">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <a href="{{ route('admin.pengeluaran.export') }}" class="btn btn-primary me-2 shadow-sm">
                        <i class="bi bi-download"></i> Export
                    </a>
                    <a href="{{ route('admin.pengeluaran.trash') }}" class="btn btn-secondary shadow-sm">
                        <i class="bi bi-trash3"></i> Data Sampah
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center" style="width: 100%;">
                    <thead class="table-primary text-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama User</th>
                            <th>Nama Pengeluaran</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($expens) > 0)
                            @foreach ($expens as $index => $expen)
                                <tr class="align-middle" style="transition: all 0.2s;">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $expen->user->name ?? 'Tidak diketahui' }}</td>
                                    <td>{{ $expen->title }}</td>
                                    <td>{{ \Carbon\Carbon::parse($expen->date)->format('d-m-Y') }}</td>
                                    <td>Rp {{ number_format($expen->amount, 0, ',', '.') }}</td>
                                    <td>{{ $expen->description ?? '-' }}</td>
                                    <td>
                                        <form action="{{ route('admin.pengeluaran.delete', $expen->id) }}"
                                              method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger shadow-sm px-3 py-1"
                                                    style="border-radius: 8px;"> Hapus
                                            </button>
                                        </form>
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
