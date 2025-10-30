@extends('template.admin')

@section('admin')
<div class="container-fluid py-4" style="margin-left: 260px; width: calc(100% - 260px); min-height: 100vh; background-color: #f8f9fa; transition: all 0.3s;">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <h3 class="fw-bold mb-4 text-center text-primary">Daftar Tabungan Pengguna</h3>
    <form action="{{ route('admin.tabungan.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search_user" class="form-control me-2" placeholder="Cari user..." value="{{ request('search_user') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>
    <div class="card shadow-sm border-0 p-4" style="border-radius: 16px; background: #ffffff;">

        <div class="d-flex justify-content-start mb-4">
            <a href="{{ route('admin.tabungan.export') }}" class="btn btn-primary me-2"><i class="bi bi-download"></i> Export</a>
            <a href="{{ route('admin.tabungan.trash') }}" class="btn btn-secondary"><i class="bi bi-trash3"></i> Data Sampah</a>
        </div>

        @forelse ($tabungans as $index => $tabungan)
            <div class="mb-5">
                <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded shadow-sm mb-2">
                    <h5 class="fw-bold text-dark mb-0">
                        {{ $index + 1 }}. {{ $tabungan->user->name ?? 'Tidak diketahui' }}
                    </h5>
                    <form action="{{ route('admin.tabungan.delete', $tabungan->id_tabungan) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger px-3">Hapus Tabungan</button>
                    </form>
                </div>

                <div class="bg-white border rounded shadow-sm p-3 mb-3">
                    <p class="mb-0 text-muted">
                        <strong>Target:</strong> Rp {{ number_format($tabungan->jumlah_target) }} |
                        <strong>Jangka Waktu:</strong> {{ $tabungan->jangka_waktu }} bulan |
                        <strong>Saldo Sekarang:</strong> Rp {{ number_format($tabungan->saldo) }}
                    </p>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle mb-3">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 10%;">No</th>
                                <th>Tanggal Setoran</th>
                                <th>Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tabungan->records as $i => $record)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $record->created_at->format('d-m-Y') }}</td>
                                    <td>Rp {{ number_format($record->jumlah) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-muted">Belum ada catatan tabungan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="alert alert-info text-center">
                Belum ada data tabungan yang tercatat.
            </div>
        @endforelse
    </div>
</div>
@endsection
