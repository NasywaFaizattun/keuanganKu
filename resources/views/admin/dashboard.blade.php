@extends('template.admin')

@section('admin')
<div class="container-fluid py-4"
     style="margin-left: 260px; width: calc(100% - 260px); padding-right: 30px; transition: all 0.3s;">
    <h3 class="fw-bold text-center mb-4 text-primary">📊 Dashboard Admin</h3>

    <!-- 🔍 Form Pencarian -->
    <form action="{{ route('admin.dashboard') }}" method="GET">
        @csrf
        <div class="row mb-3">
            <div class="col-10">
                <input type="text" name="search_user" placeholder="Cari nama user..."
                    class="form-control" value="{{ request('search_user') }}">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
            </div>
        </div>
    </form>

    <!-- 🧍 Daftar User -->
    <div class="card border-0 shadow-sm mx-auto mb-4" style="border-radius: 16px; background: #ffffff;">
        <div class="card-body p-4">
            <h5 class="fw-bold text-dark mb-3">Daftar User</h5>
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @forelse ($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-muted py-3">Tidak ada user ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 🧾 Aktivitas Keuangan -->
    <div class="card border-0 shadow-sm mx-auto"
         style="border-radius: 16px; background: #ffffff;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0">Aktivitas Terbaru</h5>
                <span class="badge bg-light text-dark px-3 py-2 shadow-sm">10 Aktivitas Terakhir</span>
            </div>

            <div class="table-responsive">
                <table class="table align-middle table-hover table-bordered rounded"
                       style="border-radius: 12px; overflow: hidden;">
                    <thead class="table-primary text-center">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama User</th>
                            <th>Judul</th>
                            <th>Nominal</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse ($activities as $index => $a)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $a->user->name ?? '-' }}</td>
                                <td class="fw-semibold">{{ $a->title }}</td>
                                <td class="text-success fw-bold">
                                    Rp {{ number_format($a->amount, 0, ',', '.') }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($a->date)->format('d M Y') }}</td>
                                <td>
                                    @if($a->type === 'Pemasukan')
                                        <span class="badge bg-success bg-gradient shadow-sm px-3 py-2">
                                            <i class="bi bi-arrow-up-circle me-1"></i>{{ $a->type }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger bg-gradient shadow-sm px-3 py-2">
                                            <i class="bi bi-arrow-down-circle me-1"></i>{{ $a->type }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-muted py-3">
                                    Belum ada aktivitas keuangan terbaru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    tbody tr:hover {
        background-color: #e8f0ff !important;
        transform: scale(1.00);
    }
    .table {
        background-color: white;
    }
</style>
@endsection
