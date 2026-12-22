@extends('layouts.app')

@section('title', 'Home')

@section('content')

    {{-- Bike types --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 mb-4 justify-content-center">
        @foreach ($categories as $category)
            <div class="col">
                <div class="panel category-card text-center h-100">
                    @if ($category->motorcycles->first())
                        <img src="{{ asset('images/' . $category->motorcycles->first()->image) }}" alt="{{ $category->name }}">
                    @else
                        <div class="no-image">No image yet</div>
                    @endif
                    <h2>{{ $category->name }}</h2>
                    <p>{{ $category->motorcycles_count }} {{ Str::plural('bike', $category->motorcycles_count) }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Order request form --}}
    <div class="panel form-panel mx-auto">
        <h2 class="panel-title">Order Request</h2>

        {{-- Change the # to route('orders.store') when OrderController is ready --}}
        <form action="#" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="motorcycle_id">Motorbike</label>
                <select class="form-select @error('motorcycle_id') is-invalid @enderror" id="motorcycle_id" name="motorcycle_id" required>
                    <option value="">Choose a motorbike</option>
                    @foreach ($motorcycles as $motorcycle)
                        <option value="{{ $motorcycle['id'] }}" @selected(old('motorcycle_id') == $motorcycle['id'])>
                            {{ $motorcycle['name'] }} ({{ $motorcycle['category']['name'] }}) - €{{ number_format($motorcycle['price']) }}
                        </option>
                    @endforeach
                </select>
                @error('motorcycle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="quantity">Quantity</label>
                <input class="form-control @error('quantity') is-invalid @enderror" type="number" id="quantity" name="quantity"
                       min="1" value="{{ old('quantity', 1) }}" required>
                @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="customer_name">Full name</label>
                <input class="form-control @error('customer_name') is-invalid @enderror" type="text" id="customer_name" name="customer_name"
                       placeholder="Enter Your Full Name" value="{{ old('customer_name') }}" required>
                @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email"
                       placeholder="Enter Your Email" value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="age">Age</label>
                <input class="form-control @error('age') is-invalid @enderror" type="number" id="age" name="age"
                       min="18" placeholder="Enter Your Age" value="{{ old('age') }}" required>
                @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-brutal w-100" type="submit">Send Order Request</button>
        </form>
    </div>

@endsection