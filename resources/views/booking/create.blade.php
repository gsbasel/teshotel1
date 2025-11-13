@extends('layouts.app')
@section('title', 'Form Pemesanan')

@section('content')
<section class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="section-title">
                    <h2>Form Pemesanan</h2>
                </div>

                <!-- Ringkasan Pemesanan -->
                <div class="alert alert-info" role="alert">
                    <h5 class="alert-heading">Ringkasan Pemesanan</h5>
                    <p class="mb-0">Anda memesan tipe kamar: <strong>{{ $room->room_type }}</strong></p>
                    <p class="mb-0">Harga: <strong>Rp {{ number_format($room->price, 2, ',', '.') }} / malam</strong></p>
                </div>

                <!-- Form Pemesanan -->
                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="guest_name">Nama Lengkap</label>
                            <input type="text" name="guest_name" id="guest_name" class="form-control form-control-modern" value="{{ old('guest_name') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control form-control-modern" value="{{ old('email') }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone">No. Telepon</label>
                        <input type="text" name="phone" id="phone" class="form-control form-control-modern" value="{{ old('phone') }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="check_in">Tanggal Check-in</label>
                            <input type="date" name="check_in" id="check_in" class="form-control form-control-modern" value="{{ old('check_in') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="check_out">Tanggal Check-out</label>
                            <input type="date" name="check_out" id="check_out" class="form-control form-control-modern" value="{{ old('check_out') }}" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-modern btn-lg btn-block">Konfirmasi Pemesanan</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection