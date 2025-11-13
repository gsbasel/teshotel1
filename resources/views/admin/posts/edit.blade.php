@extends('admin.layouts.sidebar')
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">Edit Artikel</h1>
    <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="form-group"><label>Judul</label><input type="text" name="title" class="form-control" value="{{ $post->title }}" required></div>
        <div class="form-group"><label>Penulis</label><input type="text" name="author" class="form-control" value="{{ $post->author }}" required></div>
        <div class="form-group"><label>Isi Konten</label><textarea name="content" class="form-control" rows="10">{{ $post->content }}</textarea></div>
        <div class="form-group">
            <label>Gambar (Opsional)</label>
            <input type="file" name="image" class="form-control-file" accept="image/*">
            <small>Gambar saat ini:</small><br>
            <img src="{{ asset($post->image) }}" width="150">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection