<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Cart</title>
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
                <a href="{{ route('customer.orders') }}" class="nav-link">
                    <li class="bi bi-receipt"></li>
                    My Orders
                </a>
            </li>
        </ul>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h4>My Cart</h4>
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
        @if (@session('success'))
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif 

    @if ($cartItems -> count() > 0)
        <div class="cart-container">
            <div class="cart-item">
                @foreach ( $cartItems as $item )
                <div class="cart-item">
                    <img src="{{asset('/storage/products/'.$item->product->image)}}" alt="{{$item->product->title}}" class="item-image">
                    <div class="item-details">
                        <div class="item-title">{{$item->product->title}}</div>
                        <div class="item-price">Rp{{number_format ($item->product->price,2,',',',')}}</div>
                    </div>
                    <div class="quantity-control">
                        <form action="{{route('cart.update', $item->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{$item->quantity}}" min="1" class="qty-input" onchange="this.form.submit()">
                        </form>
                    </div>
                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-remove">
                            <i class="bi bi-trash">REMOVE</i>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
            <div class="cart-summary">
                <div class="summary-title">Order Summary</div>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>Rp{{number_format($total,2,',',',')}}</span>
                </div>
                <div class="summary-total">
                    <span>Total</span>
                    <span>Rp{{number_format($total,2,',',',')}}</span>
                </div>
                <a href="{{ route('customer.checkout') }}" class="btn-checkout text-center">
                    Proceed to Checkout
                </a>
            </div>
        </div>
        @else
        <div class="empty-cart">
            <i class="bi bi-cart-x"></i>
            <h4>Your Cart is Empty</h4>
            <a href="{{ route('customer.products') }}" class="btn-checkout text-center">
                Browse Products
            </a>
        </div>
    @endif  
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>