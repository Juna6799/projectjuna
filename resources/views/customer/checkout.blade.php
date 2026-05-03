<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <a href="{{ route('customer.cart') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Back to Cart
        </a>

        @if (session('error'))
            <div class="alert alert-danger mt-3">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('processCheckout') }}" method="POST">
            @csrf
            <div class="form-section">
                <div class="form-section">
                    <div class="section-title">
                        <i class="bi bi-truck"></i> Shopping / booking Information
                    </div>
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" name="shipping_name" class="form-control" required value="{{ Auth::user()->name }}">
                    </div>
                    <div class="form-group">
                        <label for="name" class="form-label">Phone Number</label>
                        <input type="tel" name="shipping_phone" class="form-control" required placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label for="name" class="form-label">Shipping Address</label>
                        <textarea name="shipping_address" class="form-control" rows="4" required placeholder="Complete address including street,city,zip code"></textarea>
                    </div>
                    <div class="section-title mt-4">
                        <i class="bi bi-credit-card"></i> Payment Method
                    </div>
                    <div class="payment-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" id="payment-bank" value="bank_transfer" required checked>
                            <div><i class="bi bi-bank"></i><br>Bank Transfer</div>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" id="payment-cod" value="COD" required>
                            <div><i class="bi bi-cash"></i><br>Cash on Delivery</div>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" id="payment-wallet" value="e_wallet" required>
                            <div><i class="bi bi-wallet"></i><br>Wallet</div>
                        </label>
                    </div>
                </div>
                <div class="order-summary">
                    <div class="bi bi-receipt">Order Summary</div>
                    @foreach ($cartItems as $item)
                        <div class="summary-items">
                            <span>{{ $item -> product -> title}} x {{ $item -> quantity}}</span>
                            <span> Rp {{ number_format($item -> product -> price * $item -> quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="total-row">
                        <span>Total Pay</span>
                        <span> Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <button type="submit" class="btn btn-confirm">Place Order <i class="bi bi-check2"></i></button>
                </div>
            </div>
        </form>
    </div>
    <script>
        const paymentOptions = document.querySelectorAll('.payment-option input');
        paymentOptions.forEach(option => {
            option.addEventListener('click', () => {
                paymentOptions.forEach(opt => opt.parentElement.classList.remove('selected'));
                option.parentElement.classList.add('selected');
            });
        });
        const selected = document.querySelector('input[name="payment_method"]:checked');
        if (selected) {
            selected.closest('.payment-option')?.classList.add('selected');
        }
    </script>
</body>
</html>