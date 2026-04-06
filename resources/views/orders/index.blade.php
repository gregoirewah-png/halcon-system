@extends('layouts.app')

@section('content')
    <h1>Active Orders</h1>
    <a href="{{ route('orders.create') }}"><button>+ Create New Order</button></a>

    <table>
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Customer</th>
                <th>Current Status</th>
                <th>Update Status / Upload Evidence</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->invoice_number }}</td>
                <td>{{ $order->customer_name }} ({{ $order->customer_number }})</td>
                <td><strong>{{ $order->status->name }}</strong></td>
                <td>
                    <form action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <select name="status_id">
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}" {{ $order->status_id == $status->id ? 'selected' : '' }}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>

                        <div style="margin-top: 5px;">
                            <label><small>If "In Route" (Load Photo):</small></label>
                            <input type="file" name="photo_loading" accept="image/*">
                        </div>
                        <div style="margin-top: 5px;">
                            <label><small>If "Delivered" (Delivery Photo):</small></label>
                            <input type="file" name="photo_delivered" accept="image/*">
                        </div>
                        <button type="submit" style="margin-top: 5px;">Update</button>
                    </form>
                </td>
                <td>
                    <a href="{{ route('orders.show', $order->id) }}">View</a> | 
                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Archive this order?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection