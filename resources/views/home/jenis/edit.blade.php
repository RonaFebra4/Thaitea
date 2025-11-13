@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Jenis</h1>
                </div><div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard v1</li>
                    </ol>
                </div></div></div></div>
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Jenis</h3>
                    </div>
                    <div class="card-body">
                    <form action="{{ route('jenis.update', $jeni->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nama_jenis" class="form-label">Nama Jenis</label>
                            <input type="text" class="form-control" name="nama_jenis" id="nama_jenis"
                                aria-describedby="helpId" placeholder="" value="{{ old('nama_jenis', $jeni->nama_jenis) }}" />
                            @error('nama_jenis')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a class="btn btn-warning" href="{{ route('jenis.index') }}">Kembali ke Halaman Jenis</a>
                    </form>
                </div>
            </div>
        </div>
      </div>
</section>
</div>
@endsection
