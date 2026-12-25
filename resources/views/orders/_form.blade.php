{{-- Shared by the Home page order form and the edit order page --}}
<div class="mb-3">
    <label class="form-label" for="motorcycle_id">Motorbike</label>
    <select class="form-select @error('motorcycle_id') is-invalid @enderror" id="motorcycle_id" name="motorcycle_id" required>
        <option value="">Choose a motorbike</option>
        @foreach ($motorcycles as $motorcycle)
            <option value="{{ $motorcycle->id }}" @selected(old('motorcycle_id', $order->motorcycle_id ?? '') == $motorcycle->id)>
                {{ $motorcycle->name }} ({{ $motorcycle->category->name }}) - €{{ number_format($motorcycle->price) }}
            </option>
        @endforeach
    </select>
    @error('motorcycle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="quantity">Quantity</label>
    <input class="form-control @error('quantity') is-invalid @enderror" type="number" id="quantity" name="quantity"
           min="1" max="10" value="{{ old('quantity', $order->quantity ?? 1) }}" required>
    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="customer_name">Full name</label>
    <input class="form-control @error('customer_name') is-invalid @enderror" type="text" id="customer_name" name="customer_name"
           placeholder="Enter Your Full Name" value="{{ old('customer_name', $order->customer_name ?? '') }}" required>
    @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="email">Email</label>
    <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email"
           placeholder="Enter Your Email" value="{{ old('email', $order->email ?? '') }}" required>
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label class="form-label" for="age">Age</label>
    <input class="form-control @error('age') is-invalid @enderror" type="number" id="age" name="age"
           min="18" max="100" placeholder="Enter Your Age" value="{{ old('age', $order->age ?? '') }}" required>
    @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>