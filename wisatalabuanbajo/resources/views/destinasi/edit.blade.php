@extends('admin')
@section('title', 'Edit Destinasi')
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Destinasi
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li class="active">Tambah Destinasi</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="card" style="margin-left: 10px; margin-right: 10px">
            <div class="card-body">
                <form class="form form-vertical" action="{{ route('destinasi.update', $destinasi->id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-body">
                        <div class="row">
                            <!-- Nama Destinasi -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="nama-destinasi">Nama Destinasi</label>
                                    <input type="text" id="nama-destinasi" class="form-control"
                                        placeholder="Nama Destinasi" value="{{ $destinasi->nama_destinasi }}" name="nama_destinasi" required>
                                </div>
                            </div>

                            <!-- Lokasi -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="lokasi-destinasi">Lokasi</label>
                                    <input type="text" id="lokasi-destinasi" class="form-control" placeholder="Lokasi"
                                        value="{{ $destinasi->lokasi }}" name="lokasi" required>
                                </div>
                            </div>

                            <!-- Harga Tiket -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="harga-tiket">Harga Tiket</label>
                                    <input type="number" id="harga-tiket" class="form-control" placeholder="Harga Tiket"
                                        value="{{ $destinasi->harga_tiket }}" name="harga_tiket" required>
                                </div>
                            </div>

                            <!-- Gambar -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="gambar-destinasi">Upload Gambar</label>
                                    <input type="file" id="gambar-destinasi" class="form-control" name="gambar">
                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                                </div>
                                @if ($destinasi->gambar)
                                    <div class="form-group mt-3">
                                        <label>Gambar Saat Ini:</label><br>
                                        <img src="{{ asset('storage/' . $destinasi->gambar) }}" alt="Gambar Destinasi"
                                            class="img-fluid" style="max-width: 200px;">
                                    </div>
                                @endif
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1">Submit</button>
                                <a href="{{ route('destinasi.index') }}" class="btn btn-secondary me-1 mb-1">Kembali</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection
