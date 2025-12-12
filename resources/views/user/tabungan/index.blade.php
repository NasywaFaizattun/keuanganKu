@extends('template.app')

@section('content')
<div class="container py-5">

    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <h3 class="mb-4 fw-bold text-primary">Tabungan</h3>

    <div class="card mb-5 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-semibold mb-3">Tambah Tabungan Baru</h5>

            <form action="{{ route('tabungan.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="nama_tabungan" class="form-control" placeholder="Nama Tabungan" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="jumlah_target" class="form-control" placeholder="Target (Rp)" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="jangka_waktu" class="form-control" placeholder="Bulan" required>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-primary">Buat Tabungan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @foreach($tabungans as $tabungan)
    <div class="card mb-5 border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0">{{ $tabungan->nama_tabungan }}</h5>

                <span class="badge
                    {{ $tabungan->status == 'selesai' ? 'bg-success' : 'bg-primary' }}">
                    {{ ucfirst($tabungan->status) }}
                </span>
            </div>

            <p class="mb-1 text-muted small">
                Target:
                <strong>Rp {{ number_format($tabungan->jumlah_target) }}</strong> |
                Jangka Waktu:
                <strong>{{ $tabungan->jangka_waktu }} Bulan</strong> |
                Per Bulan:
                <strong>Rp {{ number_format($tabungan->per_bulan) }}</strong>
            </p>

            <p class="text-muted small">
                Terkumpul:
                <strong>Rp {{ number_format($tabungan->saldo) }}</strong> |
                Sisa:
                <strong>Rp {{ number_format($tabungan->sisa) }}</strong>
            </p>

            <div class="progress mb-4">
                <div class="progress-bar bg-success"
                    role="progressbar"
                    style="width: {{ min(100, ($tabungan->saldo / max($tabungan->jumlah_target, 1)) * 100) }}%">
                </div>
            </div>

            @if($tabungan->status != 'selesai')
            <form action="{{ route('tabungan.nabung', $tabungan->id_tabungan) }}" method="POST" class="mb-3">
                @csrf
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="number" name="jumlah" class="form-control" placeholder="Nominal (Rp)" required>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-success">Menabung</button>
                    </div>
                </div>
            </form>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tabungan->records as $record)
                            <tr>
                                <td class="text-center">{{ $record->created_at->format('d-m-Y') }}</td>
                                <td class="text-center">Rp {{ number_format($record->jumlah) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-3">
                                    Belum ada setoran
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    @endforeach

</div>
@endsection
