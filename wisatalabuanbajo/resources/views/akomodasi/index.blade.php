@extends('admin')
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Akomodasi
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Akomodasi</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('akomodasi.create') }}" class="btn btn-primary">Tambah Akomodasi</a>
                <a href="{{ route('akomodasi.export') }}" target="_blank">
                    <button class="btn btn-primary">
                        Export Data</button>
                </a>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Akomodasi</th>
                            <th>Alamat/Lokasi</th>
                            <th>Harga Permalam</th>
                            <th>Fasilitas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $key => $akomodasi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $akomodasi->nama_akomodasi }}</td>
                                <td>{{ $akomodasi->lokasi }}</td>
                                <td>{{ $akomodasi->harga_permalam }}</td>
                                <td>{{ $akomodasi->fasilitas }}</td>
                                <td>
                                    <a href="{{ route('akomodasi.edit', $akomodasi->id) }}" class="btn btn-warning">Edit</a>
                                    <form action="{{ route('akomodasi.destroy', $akomodasi->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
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
