@extends('layouts.master')
@section('content')

<div class="pc-container">
    <!-- Content Header (Page header) -->
    <div class="pc-content">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Tambah Kasir</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3><b>Tambah Kasir</b></h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('kasir.store') }}" method="post">
                            @csrf

                            <!-- Nama Kasir -->
                            <div class="mb-3">
                                <label for="nama_kasir" class="form-label">Nama Kasir</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="nama_kasir"
                                    placeholder="Masukkan nama kasir"
                                    value="{{ old('nama_kasir') }}"
                                />
                                @error('nama_kasir')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Nama kasir yang akan ditambahkan.</small>
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="username"
                                    placeholder="Masukkan username"
                                    value="{{ old('username') }}"
                                />
                                @error('username')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Username untuk kasir.</small>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    name="password"
                                    placeholder="Masukkan password"
                                />
                                @error('password')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Password untuk kasir.</small>
                            </div>

                            <!-- Kode Kasir -->
                            <div class="mb-3">
                                <label for="kd_kasir" class="form-label">Kode Kasir</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="kd_kasir"
                                    placeholder="Masukkan kode kasir"
                                    value="{{ old('kd_kasir') }}"
                                />
                                @error('kd_kasir')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Kode unik untuk kasir.</small>
                            </div>

                            <!-- Nomor Telepon -->
                            <div class="mb-3">
                                <label for="no_telp" class="form-label">Nomor Telepon</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="no_telp"
                                    placeholder="Masukkan nomor telepon"
                                    value="{{ old('no_telp') }}"
                                />
                                @error('no_telp')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Nomor telepon kasir.</small>
                            </div>

                            <!-- Tombol Simpan -->
                            <button class="btn btn-primary" type="submit">Simpan</button>
                            <a class="btn btn-warning" href="{{ route('kasir.index') }}">Kembali ke Kasir Index</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
