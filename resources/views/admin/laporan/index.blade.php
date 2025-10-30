@extends('template.admin')

@section('admin')
<div class="container-fluid py-5" style="margin-left: 220px; width: calc(100% - 220px); min-height: 100vh; background-color: #f8f9fa;">
    <h3 class="mb-4 text-center fw-bold text-primary">Laporan Keuangan per Akun</h3>
    <form action="{{ route('admin.laporan.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search_user" class="form-control me-2" placeholder="Cari user..." value="{{ request('search_user') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    @forelse($laporan as $index => $data)
        <div class="card shadow-sm mb-4 border-0" style="border-radius: 16px;">
            <div class="card-header d-flex justify-content-between align-items-center bg-light fw-bold fs-5">
                <span>{{ $index + 1 }}. {{ ucfirst($data['user']->name) }}</span>
                <a href="{{ route('admin.export') }}" class="btn btn-primary px-4">Export</a>
            </div>
            <div class="card-body">
                <p><strong>Total Pemasukan:</strong> Rp {{ number_format($data['pemasukan'], 0, ',', '.') }}</p>
                <p><strong>Total Pengeluaran:</strong> Rp {{ number_format($data['pengeluaran'], 0, ',', '.') }}</p>
                <p><strong>Saldo Akhir:</strong> Rp {{ number_format($data['saldo'], 0, ',', '.') }}</p>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6 class="text-primary fw-semibold text-center mb-2">Pemasukan</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Keterangan</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['incomes'] as $income)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($income->date)->format('d-m-Y') }}</td>
                                            <td>{{ $income->description ?? '-' }}</td>
                                            <td>Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-muted">Tidak ada pemasukan</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-danger fw-semibold text-center mb-2">Pengeluaran</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center align-middle">
                                <thead class="table-danger">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Keterangan</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data['expens'] as $expen)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($expen->date)->format('d-m-Y') }}</td>
                                            <td>{{ $expen->description ?? '-' }}</td>
                                            <td>Rp {{ number_format($expen->amount, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-muted">Tidak ada pengeluaran</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center text-muted">Belum ada laporan keuangan.</div>
    @endforelse
</div>
@endsection
