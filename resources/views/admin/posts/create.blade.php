@extends('admin.layouts.sidebar')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">Tambah Artikel Baru</h1>
    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group"><label>Judul</label><input type="text" name="title" class="form-control" value="{{ old('title') }}" required></div>
        <div class="form-group"><label>Penulis</label><input type="text" name="author" class="form-control" value="{{ old('author') }}" required></div>
        <div class="form-group"><label>Isi Konten</label><textarea name="content" class="form-control" rows="10">{{ old('content') }}</textarea></div>
        <div class="form-group"><label>Gambar (Opsional)</label><input type="file" name="image" class="form-control-file" accept="image/*"></div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection