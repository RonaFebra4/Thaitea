@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Penjualan</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3>Tabel Penjualan</h3>
                        <a class="btn btn-primary" href="{{ route('penjualan.create') }}">Tambah Data penjualan</a>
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
                                    <th>#</th>
                                    <th>No Bon</th>
                                    <th>Total</th>
                                    <th>Tanggal</th>
                                    <th>Diskon</th>
                                    <th>Status</th>
                                    <th>Bayar</th>
                                    <th>Kode Kasir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($penjualan as $p)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $t->no_bon }}</td>
                                    <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($t->tgl)->format('d-m-Y') }}</td>
                                    <td>{{ $t->diskon }}%</td>
                                    <td>{{ ucfirst($t->status) }}</td>
                                    <td>Rp {{ number_format($t->bayar, 0, ',', '.') }}</td>
                                    <td>{{ $t->kd_kasir }}</td>
                                    <td class="d-flex gap-1">
                                        <form action="{{ route('penjualan.edit', $p->id) }}" method="get">
                                            <button class="btn btn-warning btn-sm">Edit</button>
                                        </form>

                                        <form action="{{ route('penjualan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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
