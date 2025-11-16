@extends('admin')
@section('title', 'Edit Akomodasi')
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
                <form action="{{ route('akomodasi.update', $akomodasi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama Akomodasi</label>
                        <input type="text" class="form-control" name="nama_akomodasi" value="{{ $akomodasi->nama_akomodasi }}" required>
                    </div>
                    <div class="form-group">
                        <label>Alamat/Lokasi</label>
                        <input type="text" class="form-control" name="alamat" value="{{ $akomodasi->lokasi }}" required>
                    </div>
                    <div class="form-group">
                        <label>Harga Permalam</label>
                        <input type="number" class="form-control" name="harga_permalam"
                            value="{{ $akomodasi->harga_permalam }}" required>
                    </div>
                    <div class="form-group">
                        <label>Fasilitas</label>
                        <textarea class="form-control" name="fasilitas" required>{{ $akomodasi->fasilitas }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('akomodasi.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection
