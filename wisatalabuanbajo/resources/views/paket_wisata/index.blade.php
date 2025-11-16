@extends('admin')
@section('title', 'Paket Wisata')
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Paket Wisata
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Paket Wisata</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('paket_wisata.create') }}" class="btn btn-primary">Tambah Paket Wisata</a>
                <a href="{{ route('paket_wisata.export') }}" target="_blank">
                    <button class="btn btn-primary">
                        Export Data</button>
                </a>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Paket</th>
                            <th>Destinasi</th>
                            <th>Harga</th>
                            <th>Fasilitas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $paket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $paket->nama_wisata }}</td>
                                <td>{{ $paket->destinasi }}</td>
                                <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                                <td>{{ $paket->fasilitas }}</td>
                                <td>
                                    <a href="{{ route('paket_wisata.edit', $paket->id) }}" class="btn btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('paket_wisata.destroy', $paket->id) }}" method="POST"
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
