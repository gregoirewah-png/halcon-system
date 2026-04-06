@extends('layouts.app')

@section('content')
    <h1>Halcon System Dashboard</h1>
    <p>Welcome to the Halcon logistics management panel.</p>
    
    <ul>
        <li><a href="{{ route('users.index') }}">Go to Users Directory</a></li>
        <li><a href="{{ route('orders.index') }}">Go to Active Orders</a></li>
        <li><a href="{{ route('orders.archived') }}">Recover Deleted Orders</a></li>
    </ul>
@endsection