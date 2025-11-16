@extends('admin')
@section('title', 'Tambah Akomodasi')
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Akomodasi
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Tambah Akomodasi</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('akomodasi.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Akomodasi</label>
                        <input type="text" class="form-control" name="nama_akomodasi" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat/Lokasi</label>
                        <input type="text" class="form-control" name="lokasi" required>
                    </div>
                    <div class="form-group">
                        <label>Harga Permalam</label>
                        <input type="number" class="form-control" name="harga_permalam" required>
                    </div>
                    <div class="form-group">
                        <label>Fasilitas</label>
                        <textarea class="form-control" name="fasilitas" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('akomodasi.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection
