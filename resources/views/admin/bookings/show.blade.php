@extends('admin.layouts.sidebar')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">Detail Pemesanan</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Nama Tamu:</strong></div>
                    <div class="col-sm-9">{{ $booking->guest_name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Email:</strong></div>
                    <div class="col-sm-9">{{ $booking->email }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Telepon:</strong></div>
                    <div class="col-sm-9">{{ $booking->phone }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Tipe Kamar:</strong></div>
                    <div class="col-sm-9">{{ $booking->room->room_type }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Check-in:</strong></div>
                    <div class="col-sm-9">{{ \Carbon\Carbon::parse($booking->check_in)->format('d F Y') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Check-out:</strong></div>
                    <div class="col-sm-9">{{ \Carbon\Carbon::parse($booking->check_out)->format('d F Y') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Total Harga:</strong></div>
                    <div class="col-sm-9"><h4 class="text-primary">Rp {{ number_format($booking->total_price, 2, ',', '.') }}</h4></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Status:</strong></div>
                    <div class="col-sm-9">
                        @if($booking->status === 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($booking->status === 'confirmed')
                            <span class="badge badge-success">Confirmed</span>
                        @else
                            <span class="badge badge-danger">Cancelled</span>
                        @endif
                    </div>
                </div>
                
                <hr>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Kembali</a>
                
                @if($booking->status === 'pending')
                    <form action="{{ route('admin.bookings.confirm', $booking->id) }}" method="POST" style="display:inline;">
                        @csrf @method('PUT')
                        <button type="submit" class="btn btn-success">Konfirmasi</button>
                    </form>
                    <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST" style="display:inline;">
                        @csrf @method('PUT')
                        <button type="submit" class="btn btn-warning">Batalkan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection