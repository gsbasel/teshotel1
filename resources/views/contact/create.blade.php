@extends('layouts.app')
@section('title', 'Contact Us')

@section('content')
<section class="section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="section-title">
                    <h2>Contact Us</h2>
                </div>
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control form-control-modern" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control form-control-modern" value="{{ old('email') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control form-control-modern" value="{{ old('phone') }}">
                    </div>
                    <div class="mb-3">
                        <label for="message">Message</label>
                        <textarea name="message" id="message" rows="5" class="form-control form-control-modern" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-modern">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection