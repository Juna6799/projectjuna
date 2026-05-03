<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>Welcome to Customer Dashboard</h4>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('customer.dashboard') }}" class="nav-link active">
                    <li class="bi bi-speedometer"></li>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer.products') }}" class="nav-link">
                    <li class="bi bi-bag-check"></li>
                    Browser Products
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('customer.cart')}}" class="nav-link">
                    <li class="bi bi-cart3"></li>
                    My Cart
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer.orders') }}" class="nav-link {{ request()->routeIs('customer.orders') ? 'active' : '' }}">
                    <li class="bi bi-receipt"></li>
                    My Orders
                </a>
            </li>
        </ul>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h4>Order History</h4>
            <div class="user-info">
                <div class="user-avatar">ID: {{ Auth::id() }}</div>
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
        </div>
        @if ($orders->count() > 0)
           <div class="orders-table">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order Id</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                    <tr>
                        <td>{{$order->order_number}}</td>
                        <td>{{$order->created_at->format('d M Y')}}</td>
                        <td>Rp{{number_format($order->total_number,2,',',',')}}</td>
                        <td>{{str_replace('_','', $order->payment_method)}}</td>
                        <td>
                            <span class="badge-status status-{{$order->status}}">
                                {{ucfirst($order->status)}}
                            </span>
                        </td>
                        <td>
                            <a href="{{route('customer.order.show', $order->id)}}" class="btn-view">View Detais</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-3">
                {{$orders->links()}}
            </div>
            @else
            <div class="empty-state">
                <i class="bi bi-clipboard-x"></i>
                <h4>No Orders</h4>
                <a href="{{route('customer.products')}}" class="btn btn-success mt-3">Start Show</a>
            </div>
            </div> 
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>