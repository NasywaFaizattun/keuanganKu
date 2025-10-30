@extends('template.admin')

@section('admin')
<div class="container-fluid py-4"
     style="margin-left: 220px; width: calc(100% - 240px); overflow-x: auto; min-height: 100vh; background-color: #f8f9fa;">

    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-primary">Data Sampah Pemasukan</h4>
        <a href="{{ route('admin.pemasukan.index2') }}" class="btn btn-secondary"> <i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Pemasukan</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Bukti Transfer</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($incomeTrash as $index => $income)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $income->title }}</td>
                                <td>{{ \Carbon\Carbon::parse($income->date)->format('d-m-Y') }}</td>
                                <td>Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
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
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <form action="{{ route('admin.pemasukan.restore', $income->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-primary ">
                                                Kembalikan
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.pemasukan.delete_permanent', $income->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox" style="font-size: 1.5rem;"></i><br>
                                    Belum ada data pemasukan dihapus
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
