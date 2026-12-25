@extends('layouts.app')

@section('title', 'Edit Order')

@section('content')

    <div class="panel form-panel mx-auto">
        <h2 class="panel-title">Edit Order #{{ $order->id }}</h2>

        <form action="{{ route('orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')
            @include('orders._form')

            <p class="text-secondary small">The total is worked out again when you save.</p>

            <div class="d-flex gap-2">
                <button class="btn btn-brutal" type="submit">Save Changes</button>
                <a class="btn btn-outline-light" href="{{ route('orders.index') }}">Cancel</a>
            </div>
        </form>
    </div>

@endsection