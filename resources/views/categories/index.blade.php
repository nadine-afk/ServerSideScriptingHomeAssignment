@extends('layouts.app')

@section('title', 'Categories')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Categories</h2>
        <a class="btn btn-brutal" href="{{ route('categories.create') }}">+ Add Category</a>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Motorcycles</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->motorcycles_count }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-light" href="{{ route('categories.edit', $category) }}">Edit</a>

                            <form class="d-inline" action="{{ route('categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Delete {{ $category->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No categories yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection