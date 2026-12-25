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

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            @include('orders._form')

            <button class="btn btn-brutal w-100" type="submit">Send Order Request</button>
        </form>
    </div>

@endsection