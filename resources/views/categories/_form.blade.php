{{-- Shared by the create and edit pages --}}
<div class="mb-4">
    <label class="form-label" for="name">Category name</label>
    <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name"
           placeholder="e.g. SportBike" maxlength="50" value="{{ old('name', $category->name ?? '') }}" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="d-flex gap-2">
    <button class="btn btn-brutal" type="submit">{{ $button }}</button>
    <a class="btn btn-outline-light" href="{{ route('categories.index') }}">Cancel</a>
</div>