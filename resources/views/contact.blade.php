@extends('layouts.app')

@section('title', 'Contact')

@section('content')

    <div class="panel form-panel mx-auto">
        <h2 class="panel-title">Contact Us</h2>

        {{-- Change the # to a route when the contact form can send messages --}}
        <form action="#" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="name">Full name</label>
                <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name"
                       placeholder="Your Full Name" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email"
                       placeholder="Your Email" value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="phone">Contact number</label>
                <input class="form-control @error('phone') is-invalid @enderror" type="tel" id="phone" name="phone"
                       placeholder="Your Contact Number" value="{{ old('phone') }}" required>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="message">Message</label>
                <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="4"
                          placeholder="Enter your message" required>{{ old('message') }}</textarea>
                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-brutal w-100" type="submit">Send Message</button>
        </form>
    </div>

@endsection