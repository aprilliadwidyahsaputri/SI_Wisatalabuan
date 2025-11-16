@extends('admin')
@section('title', 'Edit Event')
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Event
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Edit Event</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('event.update', $event->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama Event</label>
                        <input type="text" class="form-control" name="nama_event" value="{{ $event->nama_event }}"
                            required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal & Waktu</label>
                        <input type="datetime-local" class="form-control" name="tanggal_waktu"
                            value="{{ $event->tanggal_waktu }}" required>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" class="form-control" name="lokasi" value="{{ $event->lokasi }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('event.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection
