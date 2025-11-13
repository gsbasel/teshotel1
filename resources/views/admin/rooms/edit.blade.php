@extends('admin.layouts.app')

@section('title', 'Edit Kamar')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Kamar</h1>
        <a href="{{ route('admin.rooms.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Form Edit -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Ubah Data Kamar</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="room_type">Tipe Kamar</label>
                    <input type="text" class="form-control" id="room_type" name="room_type" value="{{ $room->room_type }}" required>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="4">{{ $room->description }}</textarea>
                </div>

                <div class="form-group">
                    <label for="price">Harga per Malam</label>
                    <input type="number" class="form-control" id="price" name="price" value="{{ $room->price }}" required>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="available" {{ $room->status == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="booked" {{ $room->status == 'booked' ? 'selected' : '' }}>Dipesan</option>
                        <option value="maintenance" {{ $room->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="image">Upload Gambar Kamar (Kosongkan jika tidak ingin mengubah)</label>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*">
                    <br>
                    <small class="form-text text-muted">Gambar saat ini:</small><br>
                    <img src="{{ asset($room->image) }}" alt="{{ $room->room_type }}" width="150" class="img-thumbnail mt-2">
                </div>

                <button type="submit" class="btn btn-primary">Update Kamar</button>
            </form>
        </div>
    </div>
</div>
@endsection