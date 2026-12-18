@extends('layouts.app')

@section('title', 'Gallery')

@section('content')

    <h2 class="panel-title text-center">Our Gallery</h2>

    <div id="bikeCarousel" class="carousel slide gallery-carousel mx-auto">

        {{-- The small dots --}}
        <div class="carousel-indicators">
            @foreach ($motorcycles as $motorcycle)
                <button type="button" data-bs-target="#bikeCarousel" data-bs-slide-to="{{ $loop->index }}"
                        class="@if ($loop->first) active @endif" aria-label="Go to {{ $motorcycle['name'] }}"></button>
            @endforeach
        </div>

        {{-- One slide for each bike --}}
        <div class="carousel-inner">
            @foreach ($motorcycles as $motorcycle)
                <div class="carousel-item @if ($loop->first) active @endif">
                    @if ($motorcycle['image'])
                        <img src="{{ asset('images/' . $motorcycle['image']) }}" alt="{{ $motorcycle['name'] }}">
                    @else
                        <div class="no-image">No image yet</div>
                    @endif

                    <div class="carousel-caption">
                        <h3>{{ $motorcycle['name'] }}</h3>
                        <span class="badge bike-badge">{{ $motorcycle['category']['name'] }}</span>
                        <span class="accent fw-bold">€{{ number_format($motorcycle['price']) }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Previous and next arrows --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#bikeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bikeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

@endsection