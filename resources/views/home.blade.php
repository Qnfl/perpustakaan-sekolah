@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-12 mb-4 order-0">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Selamat Datang, {{ Auth::user()->name }}! 🎉</h5>
                        <p class="mb-4">
                            Kamu telah berhasil masuk sebagai <span class="fw-bold">{{ ucfirst(Auth::user()->role) }}</span>. 
                            Sekarang kamu bisa mulai mengelola data perpustakaan dengan mudah.
                        </p>

                        <a href="{{ url('/buku') }}" class="btn btn-sm btn-outline-primary">Lihat Koleksi Buku</a>
                    </div>
                </div>
                <div class="col-sm-5 text-center text-sm-left">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}" height="140"
                            alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                            data-app-light-img="illustrations/man-with-laptop-light.png" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Total Buku Card -->
    <div class="col-lg-3 col-md-6 col-6 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <span class="badge bg-label-primary p-2"><i class="bx bx-book fs-3"></i></span>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Buku</span>
                <h3 class="card-title mb-2">{{ \App\Models\Buku::count() }}</h3>
            </div>
        </div>
    </div>
    <!-- Total Transaksi Card -->
    <div class="col-lg-3 col-md-6 col-6 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <span class="badge bg-label-success p-2"><i class="bx bx-transfer fs-3"></i></span>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Transaksi</span>
                <h3 class="card-title mb-2">{{ \App\Models\Transaksi::count() }}</h3>
            </div>
        </div>
    </div>
    <!-- Total User Card -->
    <div class="col-lg-3 col-md-6 col-6 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                    <div class="avatar flex-shrink-0">
                        <span class="badge bg-label-info p-2"><i class="bx bx-user fs-3"></i></span>
                    </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total User</span>
                <h3 class="card-title mb-2">{{ \App\Models\User::count() }}</h3>
            </div>
        </div>
    </div>
</div>
@endsection
