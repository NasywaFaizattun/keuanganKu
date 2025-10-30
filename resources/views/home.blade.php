@extends('template.app')

@section('content')
<div class="container-fluid py-5 px-4">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="card shadow-sm p-4 text-center" style="border-radius: 20px; background: linear-gradient(135deg, #295F98, #5682B1); color: #fff;">
        <h3 class="mb-2">Saldo Total</h3>
        <h2 class="mb-3">Rp {{ number_format($saldo_total) }}</h2>
    </div>

    <div class="row text-center pt-5">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="p-3 border rounded">
                <h6 class="text-success"><i class="bi bi-cash-stack me-2"></i>Pemasukan</h6>
                <p class="mb-0">Rp {{ number_format($pendapatan) }}</p>
            </div>
        </div>
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="p-3 border rounded">
                <h6 class="text-danger"><i class="bi bi-cart-dash me-2"></i>Pengeluaran</h6>
                <p class="mb-0">Rp {{ number_format($pengeluaran) }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded">
                <h6 class="text-primary"><i class="bi bi-piggy-bank me-2"></i>Tabungan</h6>
                <p class="mb-0">Rp {{ number_format($tabungan_total) }}</p>
            </div>
        </div>
    </div>

    <div class="progress mt-4" style="height: 12px; border-radius: 10px;">
        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pendapatan / max($saldo_total,1) * 100 }}%;"></div>
        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $pengeluaran / max($saldo_total,1) * 100 }}%;"></div>
        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $tabungan_total / max($saldo_total,1) * 100 }}%;"></div>
    </div>


    <div class="row g-2 pt-5">
        <div class="col-6 col-md-3 p-1" data-aos="fade-up" data-aos-delay="0">
            <div class="overflow-hidden" style="border-radius: 12px; height: 100%;">
                <img src="{{ asset('images/1.jpeg') }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Poster 1">
            </div>
        </div>

        <div class="col-6 col-md-6 p-1 d-flex flex-column" style="gap: 8px; height: 400px;" data-aos="fade-up" data-aos-delay="100">
            <div class="overflow-hidden" style="border-radius: 12px; flex: 1;">
                <img src="{{ asset('images/2.jpeg') }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Poster 2">
            </div>
            <div class="overflow-hidden" style="border-radius: 12px; flex: 1;">
                <img src="{{ asset('images/3.jpeg') }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Poster 3">
            </div>
        </div>

        <div class="col-6 col-md-3 p-1" data-aos="fade-up" data-aos-delay="200">
            <div class="overflow-hidden" style="border-radius: 12px; height: 100%;">
                <img src="{{ asset('images/4.jpeg') }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Poster 4">
            </div>
        </div>
    </div>

    <div class="row mt-4 g-3">
        <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="0">
            <div class="card shadow-sm p-4" style="border-radius: 20px;">
                <h5 class="mb-3">Tentang Aplikasi</h5>
                <p>Aplikasi KeuanganKu membantu kamu mencatat pemasukan, pengeluaran, dan tabungan dengan mudah.
                Dilengkapi ringkasan bulanan serta fitur rating untuk meningkatkan pengalaman pengguna.</p>
            </div>
        </div>

        <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card shadow-sm p-4 text-center" style="border-radius: 20px; background: linear-gradient(135deg, #295F98, #5682B1); color: #fff;">
                <h5 class="mb-2">Rating Aplikasi</h5>
                <h2 class="mb-3">4.8 ⭐</h2>
                <p>Pengguna kami memberikan ulasan positif dan puas dengan fitur-fitur yang tersedia.</p>
            </div>
        </div>
    </div>

</div>
@endsection

@push('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true
    });
</script>
@endpush
