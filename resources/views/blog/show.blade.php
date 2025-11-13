@extends('layouts.app')
@section('title', $post->title)

@section('content')
<article class="post-detail">
    <h1>{{ $post->title }}</h1>
    <p class="post-meta">Oleh: {{ $post->author }} | {{ $post->created_at->format('d M Y') }}</p>
    
    @if($post->image)
        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="post-image">
    @endif
    
    <div class="post-body">
        <!-- {!! !!} untuk menampilkan HTML dari konten -->
        {!! $post->content !!}
    </div>
</article>
@endsection