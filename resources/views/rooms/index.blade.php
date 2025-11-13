@extends('layouts.app')
@section('title', 'Our Rooms')

@section('content')
<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Our Rooms</h2>
        </div>
        <div class="row">
            @forelse ($rooms as $room)
                <div class="col-md-4">
                    <div class="modern-card">
                        <img src="{{ asset($room->image) }}" alt="{{ $room->room_type }}">
                        <div class="modern-card-body">
                            <h5 class="modern-card-title">{{ $room->room_type }}</h5>
                            <p class="modern-card-text">{{ Str::limit($room->description, 80) }}</p>
                            <p class="h5 text-primary">Rp {{ number_format($room->price, 2, ',', '.') }} / malam</p>
                            <a href="{{ route('rooms.show', $room->id) }}" class="btn btn-modern">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <p>Tidak ada kamar yang tersedia saat ini.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection