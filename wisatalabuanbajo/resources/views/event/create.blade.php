@extends('admin')
@section('title', 'Tambah Event')
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Event
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Tambah Event</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('event.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Event</label>
                        <input type="text" class="form-control" name="nama_event" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal & Waktu</label>
                        <input type="datetime-local" class="form-control" name="tanggal_waktu" required>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" class="form-control" name="lokasi" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('event.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection
