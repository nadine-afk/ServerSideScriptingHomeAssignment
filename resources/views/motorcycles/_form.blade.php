{{-- Shared by the create and edit pages --}}
<div class="mb-3">
    <label class="form-label" for="name">Name</label>
    <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name"
           placeholder="e.g. Yamaha MT-07" maxlength="100" value="{{ old('name', $motorcycle->name ?? '') }}" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="category_id">Category</label>
    <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
        <option value="">Choose a category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $motorcycle->category_id ?? '') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="price">Price (€)</label>
    <input class="form-control @error('price') is-invalid @enderror" type="number" id="price" name="price"
           min="1" step="0.01" placeholder="e.g. 8500" value="{{ old('price', $motorcycle->price ?? '') }}" required>
    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="image">Picture</label>
    @if (! empty($motorcycle->image))
        <img class="thumb d-block mb-2" src="{{ asset('images/' . $motorcycle->image) }}" alt="{{ $motorcycle->name }}">
    @endif
    <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
    <div class="form-text text-secondary">JPG, PNG or WebP, up to 2 MB. @isset($motorcycle) Leave it empty to keep the current picture. @endisset</div>
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
              rows="3" maxlength="1000" placeholder="Optional">{{ old('description', $motorcycle->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="d-flex gap-2">
    <button class="btn btn-brutal" type="submit">{{ $button }}</button>
    <a class="btn btn-outline-light" href="{{ route('motorcycles.index') }}">Cancel</a>
</div>