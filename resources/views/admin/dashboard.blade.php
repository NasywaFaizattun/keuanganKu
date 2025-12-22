@extends('template.admin')

@section('admin')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-10 offset-md-2">
                <h5 class="m-5 text-center">Grafik Laporan Pemasukan & Pengeluaran</h5>

                <div class="row mt-5">
                    <div class="col-6">
                        <canvas id="chartIncome"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
