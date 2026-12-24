@extends('layouts.app')

@section('title', 'Add Motorcycle')

@section('content')

    <div class="panel form-panel mx-auto">
        <h2 class="panel-title">Add Motorcycle</h2>

        {{-- enctype is needed so the picture can be uploaded --}}
        <form action="{{ route('motorcycles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('motorcycles._form', ['button' => 'Add Motorcycle'])
        </form>
    </div>

@endsection