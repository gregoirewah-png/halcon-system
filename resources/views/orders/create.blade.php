@extends('layouts.app')

@section('content')
    <h1>Create New Order</h1>
    
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div>
            <label>Invoice Number:</label>
            <input type="text" name="invoice_number" required>
        </div>
        <br>
        <div>
            <label>Customer Number:</label>
            <input type="text" name="customer_number" required>
        </div>
        <br>
        <div>
            <label>Customer Name:</label>
            <input type="text" name="customer_name" required>
        </div>
        <br>
        <div>
            <label>Fiscal Data:</label>
            <textarea name="fiscal_data" required></textarea>
        </div>
        <br>
        <div>
            <label>Delivery Address:</label>
            <textarea name="delivery_address" required></textarea>
        </div>
        <br>
        <button type="submit">Create Order</button>
    </form>
@endsection