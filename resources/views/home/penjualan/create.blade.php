@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Data Penjualan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Tambah Penjualan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Tambah Penjualan</h3>
                    </div>
                    <div class="card-body">

                        <form action="{{ route('penjualan.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="no_bon" class="form-label">No Bon</label>
                                <input type="text" class="form-control" name="no_bon" id="no_bon"
                                    value="{{ old('no_bon') }}" placeholder="Masukkan nomor bon">
                                @error('no_bon')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="total" class="form-label">Total</label>
                                <input type="number" class="form-control" name="total" id="total"
                                    value="{{ old('total') }}" placeholder="Masukkan total transaksi">
                                @error('total')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tgl" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tgl" id="tgl"
                                    value="{{ old('tgl') }}">
                                @error('tgl')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="diskon" class="form-label">Diskon (%)</label>
                                <input type="number" class="form-control" name="diskon" id="diskon"
                                    value="{{ old('diskon') }}" placeholder="Masukkan diskon jika ada">
                                @error('diskon')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" name="status" id="status">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="belum_bayar" {{ old('status') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                    <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                    <option value="batal" {{ old('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                                </select>
                                @error('status')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kd_kasir" class="form-label">Kode Kasir</label>
                                <input type="text" class="form-control" name="kd_kasir" id="kd_kasir"
                                    value="{{ old('kd_kasir') }}" placeholder="Masukkan kode kasir">
                                @error('kd_kasir')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a class="btn btn-warning" href="{{ route('penjualan.index') }}">Kembali ke Halaman Transaksi</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
