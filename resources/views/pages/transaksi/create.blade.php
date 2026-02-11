@extends('layouts.master')

@section('title', 'Pinjam Buku')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Transaksi /</span> Pinjam Buku</h4>

<div class="row">
    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Form Peminjaman</h5>
                <small class="text-muted float-end">Input NIS dan Kode Buku</small>
            </div>
            <div class="card-body">
                @if(session('message'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="nis">NIS Siswa</label>
                        <input type="text" class="form-control @error('nis') is-invalid @enderror" id="nis" name="nis" value="{{ old('nis') }}" list="userList" placeholder="Masukkan NIS siswa..." autocomplete="off" />
                        <datalist id="userList">
                            @foreach($users as $user)
                            <option value="{{ $user->nis }}">{{ $user->name }}</option>
                            @endforeach
                        </datalist>
                        @error('nis')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="kode">Kode Buku</label>
                        <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode') }}" list="bukuList" placeholder="Masukkan kode buku..." autocomplete="off" />
                        <datalist id="bukuList">
                            @foreach($bukus as $buku)
                            <option value="{{ $buku->kode }}">{{ $buku->judul }}</option>
                            @endforeach
                        </datalist>
                        @error('kode')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="tanggal_pinjam">Tanggal Pinjam</label>
                        <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" />
                        @error('tanggal_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Simpan Transaksi</button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
