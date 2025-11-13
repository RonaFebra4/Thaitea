@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Penjualan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Edit Penjualan</li>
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
                        <h3 class="card-title">Form Edit Penjualan</h3>
                    </div>
                    <div class="card-body">

                        <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="no_bon" class="form-label">No Bon</label>
                                <input type="text" class="form-control" name="no_bon" id="no_bon"
                                    value="{{ old('no_bon', $penjualan->no_bon) }}">
                                @error('no_bon')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="total" class="form-label">Total</label>
                                <input type="number" class="form-control" name="total" id="total"
                                    value="{{ old('total', $penjualan->total) }}">
                                @error('total')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tgl" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tgl" id="tgl"
                                    value="{{ old('tgl', $penjualan->tgl) }}">
                                @error('tgl')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="diskon" class="form-label">Diskon (%)</label>
                                <input type="number" class="form-control" name="diskon" id="diskon"
                                    value="{{ old('diskon', $penjualan->diskon) }}">
                                @error('diskon')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" name="status" id="status">
                                    <option value="belum_bayar" {{ old('status', $penjualan->status) == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                    <option value="lunas" {{ old('status', $penjualan->status) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                    <option value="batal" {{ old('status', $penjualan->status) == 'batal' ? 'selected' : '' }}>Batal</option>
                                </select>
                                @error('status')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kd_kasir" class="form-label">Kode Kasir</label>
                                <input type="text" class="form-control" name="kd_kasir" id="kd_kasir"
                                    value="{{ old('kd_kasir', $transaksi->kd_kasir) }}">
                                @error('kd_kasir')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a class="btn btn-warning" href="{{ route('penjualan.index') }}">Kembali ke Halaman Penjualan</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
