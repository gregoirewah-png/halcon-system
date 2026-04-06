@extends('layouts.app')

@section('content')
    <h1>Track Your Order</h1>
    <form action="{{ route('order.track') }}" method="POST">
        @csrf
        <div>
            <label>Invoice #:</label>
            <input type="text" name="invoice_number" required>
        </div>
        <br>
        <div>
            <label>Customer #:</label>
            <input type="text" name="customer_number" required>
        </div>
        <br>
        <button type="submit">Search</button>
    </form>

    @if(isset($order))
        <hr>
        <h2>Order Status: {{ $order->status->name }}</h2>
        
        @if($order->status->name == 'Delivered' && $order->evidence && $order->evidence->photo_delivered)
            <p><strong>Delivered On:</strong> {{ $order->evidence->delivery_time }}</p>
            <h3>Delivery Evidence:</h3>
            <img src="{{ asset('storage/' . $order->evidence->photo_delivered) }}" alt="Delivery Photo" width="400">
        @elseif($order->status->name == 'In Process')
            <p><strong>Current Process:</strong> {{ $order->status->name }}</p>
            <p><strong>Last Updated:</strong> {{ $order->updated_at->format('Y-m-d H:i') }}</p>
        @else
            <p><strong>Last Updated:</strong> {{ $order->updated_at->format('Y-m-d H:i') }}</p>
        @endif

    @elseif(isset($error))
        <hr>
        <p style="color:red;">{{ $error }}</p>
    @endif
@endsection