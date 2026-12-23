@extends('layouts.app')

@section('title', 'Add Category')

@section('content')

    <div class="panel form-panel mx-auto">
        <h2 class="panel-title">Add Category</h2>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            @include('categories._form', ['button' => 'Add Category'])
        </form>
    </div>

@endsection