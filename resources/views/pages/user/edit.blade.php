@extends('layouts.master')

@section('title', 'Edit Anggota')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Manajemen Data /</span> Edit Anggota</h4>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <h5 class="card-header">Edit Data Anggota</h5>
            <div class="card-body">
                <form action="{{ route('anggota.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label for="nis" class="form-label">NIS</label>
                            <input class="form-control @error('nis') is-invalid @enderror" type="text" id="nis" name="nis" value="{{ old('nis', $user->nis) }}" placeholder="Masukkan NIS" autofocus />
                            @error('nis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" id="name" value="{{ old('name', $user->name) }}" placeholder="Masukkan nama lengkap" />
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="email" class="form-label">E-mail</label>
                            <input class="form-control @error('email') is-invalid @enderror" type="text" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="john.doe@example.com" />
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="kelas" class="form-label">Kelas</label>
                            <input class="form-control @error('kelas') is-invalid @enderror" type="text" id="kelas" name="kelas" value="{{ old('kelas', $user->kelas) }}" placeholder="Contoh: XII" />
                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="jurusan" class="form-label">Jurusan</label>
                            <input class="form-control @error('jurusan') is-invalid @enderror" type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $user->jurusan) }}" placeholder="Contoh: RPL" />
                            @error('jurusan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="role" class="form-label">Role</label>
                            <select id="role" name="role" class="select2 form-select @error('role') is-invalid @enderror">
                                <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-12">
                            <div class="alert alert-warning" role="alert">
                                Kosongkan password jika tidak ingin mengubahnya.
                            </div>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="password" class="form-label">Password Baru</label>
                            <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" placeholder="············" />
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" placeholder="············" />
                        </div>
                    </div>
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary me-2">Update</button>
                        <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
            <!-- /Account -->
        </div>
    </div>
</div>
@endsection
