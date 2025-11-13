@extends('admin.layouts.app')

@section('title', 'Tambah Kamar Baru')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Kamar Baru</h1>
        <a href="{{ route('admin.rooms.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Form Tambah -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Isi Data Kamar</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">    
                @csrf

                <div class="form-group">
                    <label for="room_type">Tipe Kamar</label>
                    <input type="text" class="form-control" id="room_type" name="room_type" value="{{ old('room_type') }}" required>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="price">Harga per Malam</label>
                    <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}" required>
                </div>

                <div class="form-group">
                    <label for="image">Nama File Gambar</label>
                    <div class="form-group">
    <label for="image">Upload Gambar Kamar</label>
    <input type="file" class="form-control-file" id="image" name="image" accept="image/*" required>
    <small class="form-text text-muted">Pilih file gambar (JPG, PNG, GIF).</small>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="booked" {{ old('status') == 'booked' ? 'selected' : '' }}>Dipesan</option>
                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Kamar</button>
            </form>
        </div>
    </div>
</div>
@endsection