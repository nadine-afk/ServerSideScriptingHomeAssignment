@extends('layouts.app')

@section('title', 'Edit Motorcycle')

@section('content')

    <div class="panel form-panel mx-auto">
        <h2 class="panel-title">Edit Motorcycle</h2>

        <form action="{{ route('motorcycles.update', $motorcycle) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('motorcycles._form', ['button' => 'Save Changes'])
        </form>
    </div>

@endsection