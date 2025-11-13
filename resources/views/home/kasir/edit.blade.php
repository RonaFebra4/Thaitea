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
              <li class="breadcrumb-item active">Dashboard </li>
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
                        <b>Kasir</b>
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{route('kasir.update',$kasir->id)}}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="" class="form-label">Nama</label>
                            <input
                            type="text"
                            class="form-control"
                            name="nama_kasir"
                            id=""
                            aria-describedat="helpId"
                            placeholder=""
                            value="{{$kasir->nama_kasir}}"
                            />
                            <small id="helpId" class="form-text text-muted">Help text</small>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Username</label>
                            <input
                            type="text"
                            class="form-control"
                            name="username"
                            id=""
                            aria-describedat="helpId"
                            placeholder=""
                            value="{{$kasir->username}}"
                            />
                            <small id="helpId" class="form-text text-muted">Help text</small>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Password</label>
                            <input
                            type="password"
                            class="form-control"
                            name="password"
                            id=""
                            aria-describedat="helpId"
                            placeholder=""
                            value="{{$kasir->password}}"
                            />
                            <small id="helpId" class="form-text text-muted">Help text</small>
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">Kdkasir</label>
                            <input
                            type="kd_kasir"
                            class="form-control"
                            name="k_kasir"
                            id=""
                            aria-describedat="helpId"
                            placeholder=""
                              value="{{$kasir->kd_kasir}}"
                            />
                            <small id="helpId" class="form-text text-muted">Help text</small>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">No telp</label>
                            <input
                            type="no_telp"
                            class="form-control"
                            name="no_telp"
                            id=""
                            aria-describedat="helpId"
                            placeholder=""
                              value="{{$kasir->no_telp}}"
                            />
                            <small id="helpId" class="form-text text-muted">Help text</small>
                        </div>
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
