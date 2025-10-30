@extends('template.admin')

@section('admin')
<div class="container-fluid py-4" style="margin-left: 220px; width: calc(100% - 220px); min-height: 100vh; background-color: #f7f9fc; transition: all 0.3s;">

    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <h3 class="fw-bold text-center mb-4 text-primary">Pemasukan</h3>
    <form action="{{ route('admin.pemasukan.index2') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search_user" class="form-control me-2" placeholder="Cari user..." value="{{ request('search_user') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <div class="card border-0 shadow-sm"
         style="border-radius: 16px; background: #ffffff;">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <a href="{{ route('admin.pemasukan.export') }}" class="btn btn-primary me-2 shadow-sm">
                        <i class="bi bi-download"></i> Export
                    </a>
                    <a href="{{ route('admin.pemasukan.trash') }}" class="btn btn-secondary shadow-sm">
                        <i class="bi bi-trash3"></i> Data Sampah
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle table-hover table-bordered text-center shadow-sm"
                       style=" overflow: hidden; background-color: #ffffff;">
                    <thead class="table-primary">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 20%;">Nama User</th>
                            <th style="width: 20%;">Nama Pemasukan</th>
                            <th style="width: 15%;">Tanggal</th>
                            <th style="width: 15%;">Jumlah</th>
                            <th style="width: 25%;">Keterangan</th>
                            <th>Bukti Transfer</th>
                            <th style="width: 10%;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(count($incomes) > 0)
                            @foreach ($incomes as $index => $income)
                                <tr class="table-row">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $income->user->name ?? 'Tidak diketahui' }}</td>
                                    <td class="fw-semibold text-dark">{{ $income->title }}</td>
                                    <td>{{ \Carbon\Carbon::parse($income->date)->format('d-m-Y') }}</td>
                                    <td class="text-success fw-bold">
                                        Rp {{ number_format($income->amount, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $income->description ?? '-' }}</td>
                                    <td>
                                        @if($income->photo)
                                            <a href="{{ asset('storage/' . $income->photo) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $income->photo) }}"
                                                     alt="Bukti Transfer"
                                                     class="img-thumbnail shadow-sm"
                                                     style="max-width: 90px; border-radius: 8px;">
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.pemasukan.delete', $income->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger shadow-sm"> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Belum ada data pemasukan
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<style>
    .table-row:hover {
        background-color: #f0f6ff !important;
        transition: all 0.2s ease;
    }

    .table th {
        vertical-align: middle !important;
    }

    .btn {
        border-radius: 8px !important;
        transition: all 0.2s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }
</style>
@endsection
