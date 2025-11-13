@extends('layouts.master')
@section('content')

<div class="pc-container">
    <!-- Content Header (Page header) -->
    <div class="pc-content">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard Kasir</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Kasir </li>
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
                    <h3>
                       <p>
                         <b>Data Kasir</b>
                       </p>
                        <p>
                            <a class="btn btn-primary" href="{{ route('kasir.create') }}">Tambah Data Kasir</a>
                        </p>
                    </h3>
                </div>
                <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Kasir</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>KdKasir</th>
                            <th>No Telp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ( $kasir as $k )

                <tr>
                <td>{{ $k->username }}</td>
                <td>{{ $k->password }}</td>
                <td>{{ $k->kd_kasir }}</td>
                <td>{{ $k->no_telp }}</td>
                <td>
                <!-- Mengakses id dari item individu -->
                <a class="btn btn-warning" href="{{ route('kasir.edit', $k->id) }}">Edit</a> |
                <a href="{{ route('kasir.destroy', $k->id) }}" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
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
