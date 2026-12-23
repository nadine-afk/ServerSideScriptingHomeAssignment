@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')

    <div class="panel form-panel mx-auto">
        <h2 class="panel-title">Edit Category</h2>

        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            @include('categories._form', ['button' => 'Save Changes'])
        </form>
    </div>

@endsection