@extends('layouts.master')

@section('title', 'Data Transaksi')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Transaksi /</span> Riwayat Peminjaman</h4>

@if(session('message') || session('success'))
<div class="alert alert-success alert-dismissible" role="alert">
    {{ session('message') ?? session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Transaksi Buku</h5>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Pinjam Buku
        </a>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse ($transaksis as $t)
                <tr>
                    <td>
                        @if($t->buku->cover)
                        <img src="{{ asset('storage/' . $t->buku->cover) }}" alt="Cover" class="rounded" width="40">
                        @else
                        <span class="badge bg-label-secondary">No Cover</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-semibold">{{ $t->user->name }}</span>
                            <small class="text-muted">{{ $t->user->nis }}</small>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span>{{ $t->buku->judul }}</span>
                            <small class="text-muted">{{ $t->buku->kode }}</small>
                        </div>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d M Y') }}</td>
                    <td>{{ $t->tanggal_kembali ? \Carbon\Carbon::parse($t->tanggal_kembali)->format('d M Y') : '-' }}</td>
                    <td>
                        <span class="badge {{ $t->status == 'dipinjam' ? 'bg-label-warning' : 'bg-label-success' }}">
                            {{ ucfirst($t->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                @if($t->status == 'dipinjam')
                                <a class="dropdown-item text-success" href="{{ route('transaksi.edit', $t->id) }}">
                                    <i class="bx bx-undo me-1"></i> Kembalikan
                                </a>
                                @endif
                                <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bx bx-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada riwayat transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
