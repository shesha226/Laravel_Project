@extends('orders.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">My Orders</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->count() > 0)
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>RS.{{ $order->total_price }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('orders.show', $order->id) }}"
                        class="btn btn-sm btn-primary">
                        View
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>No orders found.</p>
    @endif
</div>
@endsection