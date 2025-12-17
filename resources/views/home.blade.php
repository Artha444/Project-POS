@extends('templates.layout')

@section('content')

{{-- Bagian Utama Halaman Home --}}
<div class="container-fluid py-5 bg-light">
    {{-- Jumbotron/Header Utama --}}
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border border-success-subtle">
        <div class="container-fluid py-5 text-center">
            <h1 class="display-5 fw-bold text-success">
                Selamat Datang di Dashboard Penjualan Anda! 🚀
            </h1>
            <p class="col-md-8 fs-4 mx-auto text-muted">
                Kelola pesanan, stok, dan laporan penjualan dengan mudah di satu tempat.
            </p>
            {{-- Tombol CTA Utama --}}
            <a href="" class="btn btn-success btn-lg mt-3 shadow-lg">
                <i class="bi bi-cash-stack me-2"></i> Mulai Transaksi Baru Sekarang
            </a>
        </div>
    </div>

    {{----------------------------------------------------------}}
    {{-- BAGIAN BARU: BILAH PENCARIAN (SEARCH BAR) --}}
    {{----------------------------------------------------------}}
    <div class="row mb-5 justify-content-center">
        <div class="col-md-8 col-lg-6">
            <form action="" method="GET" class="d-flex shadow-sm rounded-pill overflow-hidden bg-white">
                <input 
                    class="form-control form-control-lg border-0 ps-4" 
                    type="search" 
                    placeholder="Cari Pesanan, Produk, atau Pelanggan..." 
                    aria-label="Search" 
                    name="query" 
                    id="searchInput"
                >
                <button class="btn btn-success px-4" type="submit">
                    <i class="bi bi-search"></i> Cari
                </button>
            </form>
        </div>
    </div>
    <hr>
    {{----------------------------------------------------------}}
    {{-- AKHIR BAGIAN BARU: BILAH PENCARIAN (SEARCH BAR) --}}
    {{----------------------------------------------------------}}
    
    {{-- Bagian Ringkasan Metrik (Cards) --}}
    <div class="row row-cols-1 row-cols-md-4 g-4 mt-3">
        
        {{-- Card 1: Total Penjualan Hari Ini --}}
        <div class="col">
            <div class="card h-100 border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-graph-up-arrow display-6 me-3"></i>
                        <div>
                            <h5 class="card-title fw-light">Penjualan Hari Ini</h5><br>
                            <p class="card-text fs-3 fw-bold">Rp 1.500.000</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Card 2: Jumlah Pesanan Baru --}}
        <div class="col">
            <div class="card h-100 border-0 shadow-sm bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-cart-fill display-6 me-3"></i>
                        <div>
                            <h5 class="card-title fw-light">Pesanan Baru</h5>
                            <p class="card-text fs-3 fw-bold">12</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Card 3: Produk Stok Rendah --}}
        <div class="col">
            <div class="card h-100 border-0 shadow-sm bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-box-seam display-6 me-3"></i>
                        <div>
                            <h5 class="card-title fw-light">Stok Rendah</h5>
                            <p class="card-text fs-3 fw-bold">5 Produk</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Card 4: Pelanggan Aktif --}}
        <div class="col">
            <div class="card h-100 border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-people-fill display-6 me-3"></i>
                        <div>
                            <h5 class="card-title fw-light">Pelanggan Aktif</h5>
                            <p class="card-text fs-3 fw-bold">87</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    {{-- Bagian Papan Informasi Cepat (Quick Actions) --}}
    <div class="row mt-5">
        <h3 class="mb-3 text-secondary">Aksi Cepat ⚡</h3>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-success"><i class="bi bi-plus-circle-fill me-2"></i> Tambah Produk Baru</h5>
                    <p class="card-text text-muted">Daftarkan item atau layanan baru ke dalam sistem inventaris.</p>
                    <a href="" class="btn btn-outline-success mt-auto">Go</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-primary"><i class="bi bi-clipboard-data-fill me-2"></i> Lihat Laporan Penjualan</h5>
                    <p class="card-text text-muted">Analisis kinerja bisnis Anda secara mendalam.</p>
                    <a href="" class="btn btn-outline-primary mt-auto">Go</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-warning"><i class="bi bi-gear-fill me-2"></i> Pengaturan Aplikasi</h5>
                    <p class="card-text text-muted">Sesuaikan profil toko dan konfigurasi sistem.</p>
                    <a href="" class="btn btn-outline-warning mt-auto">Go</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection