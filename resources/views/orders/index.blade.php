@extends('layouts.app')

@section('title', 'Orders')

@section('content')

    <h2 class="mb-4">Orders</h2>

    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Motorcycle</th>
                    <th>Qty</th>
                    <th>Age</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->email }}</td>
                        <td>{{ $order->motorcycle->name }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ $order->age }}</td>
                        <td class="accent fw-bold">€{{ number_format($order->total_price, 2) }}</td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-warning" href="{{ route('orders.invoice', $order) }}">Invoice</a>
                            <a class="btn btn-sm btn-outline-light" href="{{ route('orders.edit', $order) }}">Edit</a>

                            <form class="d-inline" action="{{ route('orders.destroy', $order) }}" method="POST"
                                  onsubmit="return confirm('Delete order #{{ $order->id }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No orders yet. They appear here when someone sends the form on the Home page.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection