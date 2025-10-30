@extends('template.app')

@section('content')
<div class="container py-5" style="max-width: 800px;">
    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-header bg-gradient" style="background: #295F98;">
            <h5 class="mb-0 fw-semibold" style="color: #FFFFFF;">
                <i class="bi bi-cash-stack me-2"></i> Tambah Pengeluaran
            </h5>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('pengeluaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label fw-semibold">Nama Pengeluaran</label>
                        <input type="text" name="title" id="title" class="form-control rounded-3" placeholder="Masukan nama pengeluaran" required>
                    </div>

                    <div class="col-md-6">
                        <label for="amount" class="form-label fw-semibold">Jumlah (Rp)</label>
                        <input type="number" name="amount" id="amount" class="form-control rounded-3" placeholder="Masukkan jumlah" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="date" class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="date" id="date" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-6">
                        <label for="photo" class="form-label fw-semibold">Bukti Transaksi</label>
                        <input type="file" name="photo" id="photo" class="form-control rounded-3" accept="image/*">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Keterangan</label>
                    <textarea name="description" id="description" rows="4" class="form-control rounded-3" placeholder="Tuliskan keterangan tambahan..."></textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('pengeluaran.index') }}" class="btn btn-light border rounded-pill px-4">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        Simpan Pengeluaran <i class="bi bi-check-circle ms-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
