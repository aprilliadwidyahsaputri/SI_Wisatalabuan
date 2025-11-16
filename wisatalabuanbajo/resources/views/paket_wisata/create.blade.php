@extends('admin')
@section('title', 'Tambah Paket Wisata')
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Paket Wisata
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Tambah Paket Wisata</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('paket_wisata.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Paket Wisata</label>
                        <input type="text" class="form-control" name="nama_wisata" required>
                    </div>
                    <div class="form-group">
                        <label>Destinasi</label>
                        <input type="text" class="form-control" name="destinasi" required>
                    </div>
                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number" class="form-control" name="harga" required>
                    </div>
                    <div class="form-group">
                        <label>Fasilitas</label>
                        <textarea class="form-control" name="fasilitas" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('paket_wisata.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection
