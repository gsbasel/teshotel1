@extends('layouts.app')
@section('title', 'About Us')

@section('content')
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="section-title text-left">
                    <h2>About Us</h2>
                </div>
                <p>The passage experienced a surge in popularity during the 1960s when Letraset used it on their dry-transfer sheets, and again during the 90s as desktop publishers bundled the text with their software.</p>
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</p>
                <p>It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages.</p>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('images/about.png') }}" alt="About Us" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Our Features</h2>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="text-center feature-box">
                    <i class="fa fa-map-marker fa-3x mb-3 text-primary"></i>
                    <h5>Prime Location</h5>
                    <p>Located in the heart of the city with easy access to major attractions.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center feature-box">
                    <i class="fa fa-star fa-3x mb-3 text-primary"></i>
                    <h5>Luxury Rooms</h5>
                    <p>Well-appointed rooms with modern amenities and elegant furnishings.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center feature-box">
                    <i class="fa fa-utensils fa-3x mb-3 text-primary"></i>
                    <h5>Fine Dining</h5>
                    <p>Exquisite culinary experiences with a variety of cuisines.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection