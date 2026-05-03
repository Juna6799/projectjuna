<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('admin.sidebar')
<div class="main-content">
    <h4>Welcome to Admin Dashboard</h4>
    <div class="user-info">
        <div class="user-avatar">
            {{ Str::upper(Str::substr(Auth::user()?->name ?? 'User', 0, 1)) }}
        </div>
       <div>
        <strong>{{ Auth::user()?->name ?? 'Guest' }}</strong>
        <form action="{{route('logout')}}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
        </div>    
    </div>

    <div class="stats-row">
        <div class="stat-grid">
            <div class="stat-icon purple">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <h3>{{ number_format($productCount ?? 0) }}</h3>
                <p>Total Products</p>
            </div>
        </div>

        <div class="stat-grid">
            <div class="stat-icon purple">
                <i class="bi bi-cart"></i>
            </div>
            <div>
                <h3>{{ number_format($orderCount ?? 0) }}</h3>
                <p>Total Orders</p>
            </div>
        </div>

        <div class="stat-grid">
            <div class="stat-icon purple">
                <i class="bi bi-currency-dollar"></i>
            </div>
            <div>
                <h3>Rp {{ number_format($revenue ?? 0, 0, ',', '.') }}</h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>

    <div class="quick-action">
        <p>Quick Action</p>
        <a href="{{ route('products.index') }}" class="action-btn">
            <i class="bi bi-box-seam"></i> Manage Products
        </a>
        <a href="{{ route('products.create') }}" class="action-btn">
            <i class="bi bi-plus-circle"></i> Add New Product
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>