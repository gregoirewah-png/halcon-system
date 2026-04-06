@extends('layouts.app')

@section('content')
    <h1>Archived Orders</h1>

    <table>
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Customer</th>
                <th>Date Archived</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->invoice_number }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->updated_at }}</td>
                <td>
                    <form action="{{ route('orders.restore', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit">Restore Order</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection