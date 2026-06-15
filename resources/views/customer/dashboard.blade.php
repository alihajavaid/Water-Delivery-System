@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4">
            <i class="fas fa-home me-2" style="color: var(--primary)"></i>
            Welcome, {{ $customer->name }}!
        </h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Orders</h6>
                <h2 class="text-primary">{{ $stats['total_orders'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-title text-muted">Pending Orders</h6>
                <h2 class="text-warning">{{ $stats['pending_orders'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-title text-muted">Wallet Balance</h6>
                <h2 class="text-success">SAR {{ number_format($stats['wallet_balance'], 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-title text-muted">Bottles</h6>
                <h2 class="text-info">{{ $stats['bottle_count'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Orders</h5>
            </div>
            <div class="card-body">
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th>Delivery Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td><strong>{{ $order->order_number }}</strong></td>
                                        <td>
                                            <span class="badge badge-primary">{{ ucfirst($order->status) }}</span>
                                        </td>
                                        <td>SAR {{ number_format($order->total, 2) }}</td>
                                        <td>{{ $order->delivery_date->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('customer.orders.show', $order) }}"
                                               class="btn btn-sm btn-outline-primary">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">No orders yet. <a href="{{ route('customer.orders.create') }}">Create one now!</a></p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Quick Actions</h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('customer.orders.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> New Order
                    </a>
                    <a href="{{ route('customer.addresses.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-map-marker-alt me-2"></i> Manage Addresses
                    </a>
                    <a href="{{ route('customer.wallet.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-wallet me-2"></i> Wallet
                    </a>
                    <a href="{{ route('customer.profile') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user me-2"></i> Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
