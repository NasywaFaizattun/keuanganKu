@extends('template.app')

@section('content')
<div class="container py-5">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <h3 class="mb-4 fw-bold text-primary">Tabungan</h3>

    <div class="card mb-5 p-4 shadow-sm border-0 rounded-4" style="background: #f3f7fb;">
        <h5 class="fw-semibold text-dark mb-3">Tambah Tabungan Baru</h5>
        <form action="{{ route('tabungan.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="nama_tabungan" class="form-control rounded-pill shadow-sm" placeholder="Nama Tabungan" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="jumlah_target" class="form-control rounded-pill shadow-sm" placeholder="Target (Rp)" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="jangka_waktu" class="form-control rounded-pill shadow-sm" placeholder="Bulan" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill shadow-sm fw-semibold">Buat Tabungan</button>
                </div>
            </div>
        </form>
    </div>

    @foreach($tabungans as $tabungan)
    <div class="card mb-5 p-4 shadow-sm border-0 rounded-4" style="background: #f3f7fb;">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="fw-bold mb-0">{{ $tabungan->nama_tabungan }}</h5>
            <span class="badge {{ $tabungan->status == 'selesai' ? 'bg-success' : 'bg-primary' }} py-2 px-3 rounded-pill">
                {{ ucfirst($tabungan->status) }}
            </span>
        </div>

        <p class="mb-2 text-muted small">
            Target: <strong>Rp {{ number_format($tabungan->jumlah_target) }}</strong> |
            Jangka Waktu: <strong>{{ $tabungan->jangka_waktu }} Bulan</strong> |
            Per Bulan: <strong>Rp {{ number_format($tabungan->per_bulan) }}</strong>
        </p>
        <p class="mb-3 text-muted small">
            Terkumpul: <strong>Rp {{ number_format($tabungan->saldo) }}</strong> |
            Sisa: <strong>Rp {{ number_format($tabungan->sisa) }}</strong>
        </p>

        <div class="progress mb-4" style="height: 12px; border-radius: 10px;">
            <div class="progress-bar bg-success" role="progressbar"
                style="width: {{ min(100, ($tabungan->saldo / max($tabungan->jumlah_target, 1)) * 100) }}%;">
            </div>
        </div>

        @if($tabungan->status != 'selesai')
        <form action="{{ route('tabungan.nabung', $tabungan->id_tabungan) }}" method="POST" class="mb-3">
            @csrf
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="number" name="jumlah" class="form-control rounded-pill shadow-sm" placeholder="Nominal Rp" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100 rounded-pill shadow-sm fw-semibold">Menabung</button>
                </div>
            </div>
        </form>
        @endif

        <div class="table-responsive mt-3">
            <table class="table table-hover align-middle mb-0 rounded-4 overflow-hidden shadow-sm" style="background: #fff;">
                <thead class="table-primary text-dark">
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
                            <td colspan="2" class="text-center text-muted py-3">Belum ada setoran</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>
@endsection
