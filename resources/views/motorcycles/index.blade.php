@extends('layouts.app')

@section('title', 'Motorcycles')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Motorcycles</h2>
        <a class="btn btn-brutal" href="{{ route('motorcycles.create') }}">+ Add Motorcycle</a>
    </div>

    {{-- Filter and sort. GET puts the choices in the URL, e.g. /motorcycles?category=sportbike&sort=price_low --}}
    <form class="panel filter-bar d-flex flex-wrap gap-3 align-items-end mb-4" action="{{ route('motorcycles.index') }}" method="GET">
        <div>
            <label class="form-label" for="category">Category</label>
            <select class="form-select" id="category" name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->url_name }}" @selected(request('category') == $category->url_name)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label" for="sort">Sort by</label>
            <select class="form-select" id="sort" name="sort">
                <option value="oldest" @selected($sort == 'oldest')>Oldest first</option>
                <option value="name" @selected($sort == 'name')>Name (A to Z)</option>
                <option value="price_low" @selected($sort == 'price_low')>Price (low to high)</option>
                <option value="price_high" @selected($sort == 'price_high')>Price (high to low)</option>
            </select>
        </div>

        <button class="btn btn-brutal" type="submit">Apply</button>
        <a class="btn btn-outline-light" href="{{ route('motorcycles.index') }}">Clear</a>
    </form>

    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Picture</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($motorcycles as $motorcycle)
                    <tr>
                        <td>{{ $motorcycle->id }}</td>
                        <td>
                            @if ($motorcycle->image)
                                <img class="thumb" src="{{ asset('images/' . $motorcycle->image) }}" alt="{{ $motorcycle->name }}">
                            @else
                                <div class="thumb no-image">No image</div>
                            @endif
                        </td>
                        <td>{{ $motorcycle->name }}</td>
                        <td><span class="badge bike-badge">{{ $motorcycle->category->name }}</span></td>
                        <td>€{{ number_format($motorcycle->price) }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-light" href="{{ route('motorcycles.edit', $motorcycle) }}">Edit</a>

                            <form class="d-inline" action="{{ route('motorcycles.destroy', $motorcycle) }}" method="POST"
                                  onsubmit="return confirm('Delete {{ $motorcycle->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No motorcycles found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection