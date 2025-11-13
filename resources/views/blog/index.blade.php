@extends('layouts.app')
@section('title', 'Blog')

@section('content')
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Blog & Articles</h2>
        </div>
        <div class="row">
            @forelse ($posts as $post)
                <div class="col-md-8 mb-4">
                    <div class="modern-card">
                        <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" class="img-fluid">
                        <div class="modern-card-body">
                            <h5 class="modern-card-title"><a href="{{ route('blog.show', $post->id) }}" class="text-dark">{{ $post->title }}</a></h5>
                            <p class="text-muted">By {{ $post->author }} | {{ $post->created_at->format('d M Y') }}</p>
                            <p class="modern-card-text">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                            <a href="{{ route('blog.show', $post->id) }}" class="btn btn-modern">Read More</a>
                        </div>
                    </div>
                </div>
            @empty
                <p>Belum ada artikel.</p>
            @endforelse
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $posts->links() }}
        </div>
    </div>
</section>
@endsection