@extends('template.admin')

@section('admin')
<div class="container-fluid py-4" style="margin-left: 260px; width: calc(100% - 260px); min-height: 100vh; background-color: #f8f9fa; transition: all 0.3s;">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <h3 class="fw-bold mb-4 text-center text-primary">Data Sampah Tabungan</h3>
    <div class="card shadow-sm border-0 p-4" style="border-radius: 16px; background: #ffffff;">

        <div class="d-flex justify-content-end mb-4">
            <a href="{{ route('admin.tabungan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        @forelse ($tabunganTrash as $index => $tabungan)
            <div class="mb-5">
                <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded shadow-sm mb-2">
                    <h5 class="fw-bold text-dark mb-0">
                        {{ $index + 1 }}. {{ $tabungan->user->name ?? 'Tidak diketahui' }}
                    </h5>
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.tabungan.restore', $tabungan->id_tabungan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-primary px-3">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.tabungan.delete_permanent', $tabungan['id_tabungan']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger px-3">Hapus</button>
                        </form>
                    </div>
                </div>

                <div class="bg-white border rounded shadow-sm p-3 mb-3">
                    <p class="mb-0 text-muted">
                        <strong>Target:</strong> Rp {{ number_format($tabungan->jumlah_target) }} |
                        <strong>Jangka Waktu:</strong> {{ $tabungan->jangka_waktu }} bulan |
                        <strong>Saldo Sekarang:</strong> Rp {{ number_format($tabungan->saldo) }}
                    </p>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover text-center align-middle mb-3">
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
            <div class="alert alert-info text-center">Belum ada data tabungan yang tercatat.</div>
        @endforelse
    </div>
</div>
@endsection
