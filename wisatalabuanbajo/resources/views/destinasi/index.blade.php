@extends('admin')
@section('title', 'Destinasi')
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Destinasi Wisata
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Destinasi Wisata</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('destinasi.create') }}"><button class="btn btn-primary">Tambah
                        Destinasi</button></a>
                <a href="{{ route('destinasi.export') }}" target="_blank">
                    <button class="btn btn-primary">
                        Export Data</button>
                </a>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Gambar</th>
                            <th>Nama Destinasi</th>
                            <th>Lokasi</th>
                            <th>Harga Tiket</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $destinasi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ asset('storage/' . $destinasi->gambar) }}"
                                        alt="Gambar {{ $destinasi->nama }}" width="100">
                                </td>
                                <td>{{ $destinasi->nama_destinasi }}</td>
                                <td>{{ $destinasi->lokasi }}</td>
                                <td>Rp {{ number_format($destinasi->harga_tiket, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('destinasi.edit', $destinasi->id) }}"
                                        class="btn btn-primary font-weight-bold text-xs" data-toggle="tooltip"
                                        data-original-title="Edit Destinasi">
                                        Edit
                                    </a>
                                    <form action="{{ route('destinasi.destroy', $destinasi->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger font-weight-bold text-xs">
                                            Delete
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </section>
    <!-- /.content -->
@endsection
