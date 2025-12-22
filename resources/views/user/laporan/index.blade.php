@extends('template.app')

@section('content')
    <div class="container py-4" style="max-width: 1200px;">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h3 class="fw-bold mb-4 text-primary">Laporan Keuangan</h3>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-2">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Pemasukan</h6>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($pemasukan, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-2">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Pengeluaran</h6>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-2">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Saldo Akhir</h6>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($saldo, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>

        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-2">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="fw-semibold mb-0">Pemasukan</h6>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered rounded-2">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Keterangan</th>
                                        <th class="text-end">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($incomeList as $income)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($income->date)->format('d/m/Y') }}</td>
                                            <td>{{ $income->description ?? '-' }}</td>
                                            <td class="text-end">
                                                Rp {{ number_format($income->amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">
                                                Belum ada data pemasukan
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>


            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-2">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="fw-semibold mb-0">Pengeluaran</h6>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered rounded-2">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Keterangan</th>
                                        <th class="text-end">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($expenList as $expen)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($expen->date)->format('d/m/Y') }}</td>
                                            <td>{{ $expen->description ?? '-' }}</td>
                                            <td class="text-end">
                                                Rp {{ number_format($expen->amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">
                                                Belum ada data pengeluaran
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
