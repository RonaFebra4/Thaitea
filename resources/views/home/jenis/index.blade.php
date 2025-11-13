@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Jenis</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Tabel jenis</h3>
                        <h3>

                            <a class="btn btn-primary" href="{{route('jenis.create')}}">Tambah Data Jenis</a>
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
                                    <td>Nama Jenis</td>
                                    <td>Action</td>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jenis as $u)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $u->nama_jenis }}</td>
                                    <td class="d-flex gap-1">
                                        <form action="{{ route('jenis.edit', $u->id) }}" method="get">
                                            <button class="btn btn-warning">Edit</button>
                                        </form>

                                        <form action="{{ route('jenis.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data ini ?')">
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
