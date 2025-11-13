@extends('layouts.app')
@section('title', $room->room_type)

@section('content')
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <!-- Kolom untuk Gambar Kamar -->
            <div class="col-md-7">
                <img src="{{ asset($room->image) }}" alt="{{ $room->room_type }}" class="img-fluid rounded shadow">
            </div>
            
            <!-- Kolom untuk Informasi Detail -->
            <div class="col-md-5">
                <h2 class="mb-3">{{ $room->room_type }}</h2>
                <p class="text-muted mb-4">{{ $room->description }}</p>
                
                <div class="d-flex align-items-center mb-4">
                    <h4 class="text-primary font-weight-bold">Rp {{ number_format($room->price, 2, ',', '.') }}</h4>
                    <span class="ml-2">/ malam</span>
                </div>
                
                <div class="room-status mb-4">
                    @if($room->status === 'available')
                        <span class="badge badge-success p-2">Tersedia</span>
                    @else
                        <span class="badge badge-danger p-2">Tidak Tersedia</span>
                    @endif
                </div>
                
                @if($room->status === 'available')
                    <a href="{{ route('booking.create', $room->id) }}" class="btn btn-modern btn-lg">Booking Sekarang</a>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection