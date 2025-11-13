@extends('layouts.master')

@section('content')

<div class="pc-container">
    <<div class="pc-content">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Minuman</h1>
                </div>

            </div>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Tabel Minuman</h3>
                        <h3>
                            <a class="btn btn-primary" href="{{route('minuman.create')}}">Tambah Data Minuman</a>
                        </h3>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <td>#</td>
                                    <td>Photo</td>
                                    <td>Nama Minuman</td>
                                    <td>Harga</td>
                                    <td>Stok</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($minuman as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($item->photo)
                                              <img src="{{ asset('assets/img/' . $item->photo) }}" width="100">
                                        @else
                                            Tidak ada photo
                                        @endif
                                    </td>
                                    <td>{{ $item->nama_minuman }}</td>
                                    <td>{{ $item->harga }}</td>
                                    <td>{{ $item->stok }}</td>
                                    <td class="d-flex gap-1">
                                        <form action="{{ route('minuman.edit', $item->id) }}" method="get">
                                            <button class="btn btn-warning">Edit</button>
                                        </form>

                                        <form action="{{ route('minuman.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data ini ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
