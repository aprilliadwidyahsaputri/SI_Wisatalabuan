@extends('admin')
@section('title', 'Event')
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Event
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Event</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('event.create') }}" class="btn btn-primary">Tambah Event</a>
                <a href="{{ route('event.export') }}" target="_blank">
                    <button class="btn btn-primary">
                        Export Data</button>
                </a>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Event</th>
                            <th>Tanggal & Waktu</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $event)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $event->nama_event }}</td>
                                <td>{{ $event->tanggal_waktu }}</td>
                                <td>{{ $event->lokasi }}</td>
                                <td>
                                    <a href="{{ route('event.edit', $event->id) }}" class="btn btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('event.destroy', $event->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $data->links() }}
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection
