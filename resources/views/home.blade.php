@extends('layouts.app')
@section('title', 'Home')

@section('content')
<!-- Hero Section dengan Form Booking -->
<section class="hero-keto">
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-1">
                <div class="booking-form-keto">
                    <h2>Book A Room Online</h2>
                    <form action="{{ route('rooms.index') }}" method="GET">
                        <div class="form-group mb-3">
                            <label for="arrival">Arrival</label>
                            <input type="date" class="form-control" id="arrival" name="check_in" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="departure">Departure</label>
                            <input type="date" class="form-control" id="departure" name="check_out" required>
                        </div>
                        <button type="submit" class="btn btn-check-availability">Check Availability</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection