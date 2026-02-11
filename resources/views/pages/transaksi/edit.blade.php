@extends('layouts.master')

@section('title', 'Pengembalian Buku')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Transaksi /</span> Pengembalian Buku</h4>

<div class="row">
    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Form Pengembalian</h5>
                <small class="text-muted float-end">Detail Peminjaman</small>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-2">
                        @if($transaksi->buku->cover)
                        <img src="{{ asset('storage/' . $transaksi->buku->cover) }}" alt="Cover" class="rounded img-fluid">
                        @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 150px">
                            <i class="bx bx-book-alt text-secondary" style="font-size: 3rem"></i>
                        </div>
                        @endif
                    </div>
                    <div class="col-md-10">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="150">Nama Peminjam</th>
                                <td>: {{ $transaksi->user->name }} ({{ $transaksi->user->nis }})</td>
                            </tr>
                            <tr>
                                <th>Judul Buku</th>
                                <td>: {{ $transaksi->buku->judul }} ({{ $transaksi->buku->kode }})</td>
                            </tr>
                            <tr>
                                <th>Tanggal Pinjam</th>
                                <td>: {{ \Carbon\Carbon::parse($transaksi->tanggal_pinjam)->format('d F Y') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr class="my-4">

                <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="tanggal_kembali">Tanggal Kembali</label>
                        <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali', date('Y-m-d')) }}" />
                        @error('tanggal_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-success me-2">Proses Pengembalian</button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
