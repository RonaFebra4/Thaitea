@extends('layouts.master')

@section('content')

<div class="pc-container">
    <div class="pc-content">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Minuman</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Edit Minuman</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Minuman</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('minuman.update', $minuman->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nama_minuman">Nama Minuman</label>
                        <input type="text" name="nama_minuman" id="nama_minuman" class="form-control" value="{{ old('nama_minuman', $minuman->nama_minuman) }}" required>
                        @error('nama_minuman')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>



                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" name="harga" id="harga" class="form-control" value="{{ old('harga', $minuman->harga) }}" required>
                        @error('harga')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" name="stok" id="stok" class="form-control" value="{{ old('stok', $minuman->stok) }}" required>
                        @error('stok')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="photo">Photo Saat Ini</label>
                        @if ($minuman->photo)
                            <img src="{{ asset('assets/img/' . $minuman->photo) }}" width="100">





                        @else
                            <p>Tidak ada photo saat ini.</p>
                        @endif
                        <input type="file" name="photo" id="photo" class="form-control-file">
                        @error('photo')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('minuman.index') }}" class="btn btn-warning">Kembali</a>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
