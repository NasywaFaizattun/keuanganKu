@extends('template.app')

@section('content')
<div class="container-fluid py-4 mt-5">

    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
        <h4 class="fw-bold text-primary mb-0">Daftar Pemasukan</h4>
        <a href="{{ route('pemasukan.create') }}" class="btn btn-primary shadow-sm rounded-pill px-">
            + Tambah Pemasukan
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-primary text-dark">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 20%">Nama Pemasukan</th>
                        <th style="width: 15%">Tanggal</th>
                        <th style="width: 15%">Jumlah</th>
                        <th style="width: 20%">Keterangan</th>
                        <th style="width: 15%">Bukti Transfer</th>
                        <th style="width: 10%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($incomes as $index => $income)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $income->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($income->date)->format('d-m-Y') }}</td>
                            <td>Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                            <td>{{ $income->description ?? '-' }}</td>
                            <td>
                                @if($income->photo)
                                    <a href="{{ asset('storage/' . $income->photo) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $income->photo) }}" alt="Bukti Transfer" class="img-thumbnail rounded-3 shadow-sm"style="max-width: 80px; border: 2px solid #eaeaea;">
                                    </a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('pemasukan.edit', $income->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3"> Edit
                                    </a>
                                    <form action="{{ route('pemasukan.delete', $income->id) }}"method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data pemasukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
