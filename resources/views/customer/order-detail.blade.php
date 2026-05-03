<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>Welcome to Customer Portal</h4>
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
                <a href="" class="nav-link">
                    <li class="bi bi-receipt"></li>
                    My Orders
                </a>
            </li>
        </ul>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h4>Order Detail</h4>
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
        </div>
        <a href="{{route('customer.orders')}}" class="back-btn">
            <i class="bi bi-arrow-left"></i> Back to Orders
        </a>
        <div class="content-card">
            <div class="section-header"> Order Information</div>
        </div>
        <div class="info-grid">
            <div>
                <div class="info-label">Order Number</div>
                <div class="info-value">{{ $order->order_number }}</div>
            </div>
            <div>
                <div class="info-label">Date Placed</div>
                <div class="info-value">{{ $order->created_at->format('d M Y') }}</div>
            </div>
            <div>
                <div class="info-label">Order Status</div>
                <div class="info-value"> 
                    <span class="badge-status status-{{ ucfirst($order->status)}}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>
             <div>
                <div class="info-label">Payment Method</div>
                <div class="info-value text-uppercase">{{ str_replace('_', ' ',($order->payment_method))}}</div>
            </div>
        </div>
        <div class="contact-card">
            <div class="section-header">Shipping Details</div>
            <div class="info-grid">
                <div class="info-label">Receipent Name</div>
                <div class="info-value">{{ $order->shipping_name }}</div>
            </div>

            <div>
                <div class="info-label">Phone Number</div>
                <div class="info-value">{{ $order->shipping_phone }}</div>
            </div>

            <div class="grid-column:span 2;">
                <div class="info-label">Shipping Address</div>
                <div class="info-value">{{ $order->shipping_address }}</div>
            </div>
        </div>
    </div>
    <div class="content-card">
        <div class="section-header">Order Items</div>
        <table class="order-items-table">
            <thead>
                <tr></tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $item)
                    <tr>
                        <td>
                            <div class="item-row">
                                <img src="{{asset('/storage/products/' .$item->product->image)}}" alt="{{ $item->product->name }}" class="item-image">
                            </div>
                        </td>

                        <td>Rp {{number_format($item->price,2,',',',')}}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="text-end" style="font-weight: 600;">Rp {{number_format($item->price * $item->quantity,2,',',',')}}</td>
                    </tr>
                @endforeach
                <tr>
                    <td>Total Amount</td>
                    <td>Rp {{number_format($order->total_number,2,',',',')}}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>