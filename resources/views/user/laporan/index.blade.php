@extends('template.app')

@section('content')
<div class="container py-5" style="max-width: 1200px;">
    <div class="text-center mb-2">
        <h3 class="fw-bold text-primary mb-2"><i class="bi bi-graph-up me-2"></i> Laporan Keuangan</h3>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-4 rounded-4" style="background: #E3F2FD;">
                <i class="bi bi-cash-stack fs-2 text-primary mb-2"></i>
                <h6 class="fw-semibold text-muted">Total Pemasukan</h6>
                <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($pemasukan, 0, ',', '.') }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-4 rounded-4" style="background: #FDECEA;">
                <i class="bi bi-cart-dash fs-2 text-danger mb-2"></i>
                <h6 class="fw-semibold text-muted">Total Pengeluaran</h6>
                <h4 class="fw-bold text-danger mb-0">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-4 rounded-4" style="background: #E8F5E9;">
                <i class="bi bi-wallet2 fs-2 text-success mb-2"></i>
                <h6 class="fw-semibold text-muted">Saldo Akhir</h6>
                <h4 class="fw-bold text-success mb-0">Rp {{ number_format($saldo, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-gradient text-white rounded-top-4" style="background: #295F98;">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-arrow-down-circle me-2"></i>Pemasukan</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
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
                                        <td class="text-end fw-semibold text-success">
                                            Rp {{ number_format($income->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">Belum ada data pemasukan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-gradient text-white rounded-top-4" style="background: #C62828;">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-arrow-up-circle me-2"></i>Pengeluaran</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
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
                                        <td class="text-end fw-semibold text-danger">
                                            Rp {{ number_format($expen->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">Belum ada data pengeluaran</td>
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
