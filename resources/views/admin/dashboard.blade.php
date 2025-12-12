@extends('template.admin')

@section('admin')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-10 offset-md-2">
                <h5 class="m-5 text-center">Grafik Laporan Pemasukan & Pengeluaran 12 Bulan Terakhir</h5>

                <div class="row mt-5">
                    <div class="col-6">
                        <canvas id="chartIncome"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $.ajax({
                url: "{{ route('admin.pemasukan.chart.income') }}",
                method: "GET",
                success: function(res) {
                    renderIncomeChart(res.labels, res.data);
                },
                error: function(err) {
                    alert('Gagal mengambil data pemasukan!');
                }
            });

        });

        const ctxIncome = document.getElementById('chartIncome').getContext('2d');

        function renderIncomeChart(labels, data) {
            new Chart(ctxIncome, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pemasukan 12 Bulan Terakhir',
                        data: data,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

    </script>
@endpush
