@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="row align-items-center my-5">
    <div class="col-lg-6">
        <h1 class="display-4 fw-bold mb-4">
            <span style="background: linear-gradient(135deg, #0099ff, #00cfff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                Premium Bottled Water Delivery
            </span>
        </h1>
        <p class="lead text-muted mb-4">
            Experience the freshest premium bottled water delivered right to your doorstep.
            Fast, reliable, and always fresh.
        </p>
        <div class="d-flex gap-3">
            @auth
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('customer.orders.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-cart me-2"></i> Order Now
                    </a>
                @endif
            @else
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-user-plus me-2"></i> Get Started
                </a>
            @endauth
            <a href="#features" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-info-circle me-2"></i> Learn More
            </a>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="text-center">
            <div style="font-size: 10rem; color: #0099ff; animation: float 3s ease-in-out infinite;">
                💧
            </div>
        </div>
    </div>
</div>

<div id="features" class="row my-5">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🚚</div>
                <h5 class="card-title">Fast Delivery</h5>
                <p class="card-text">Get your water delivered within 24 hours</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;">✅</div>
                <h5 class="card-title">Quality Assured</h5>
                <p class="card-text">100% pure and tested water</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div style="font-size: 3rem; margin-bottom: 1rem;">💰</div>
                <h5 class="card-title">Best Prices</h5>
                <p class="card-text">Competitive pricing with loyalty rewards</p>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
</style>
@endsection
