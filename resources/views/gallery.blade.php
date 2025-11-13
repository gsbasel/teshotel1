@extends('layouts.app')
@section('title', 'Gallery')

@section('content')
<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Gallery</h2>
        </div>
        <div class="row">
            @foreach ($galleryItems as $item)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="modern-card">
                        <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                        <div class="modern-card-body text-center">
                            <h5>{{ $item->title }}</h5>
                            <p>{{ $item->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection