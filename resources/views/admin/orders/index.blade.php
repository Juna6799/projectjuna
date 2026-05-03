<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Manage Orders Admin</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('admin.sidebar')
    <div class="main-content">
        <h3 class="mb-4">Manage Orders</h3>
        <div class="card-header">
            <h4>Orders List</h4>
        </div>
        <div class="card-body">
            @if (session('success'))
            <div class="alert alert-success" role="alert"> {{ session('success') }}        
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ number_format($order->total_number,2,',','.') }}</td>
                                    <td class="text-uppercase">{{str_replace('-', '', $order->payment_method)}}</td>
                                    <td>
                                       <span class="badge-status status-{{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                       </span>
                                    </td>
                                <td>
                                       <span class="badge-status status-{{ $order->payment_status }}">
                                        {{ ucfirst($order->payment_status) }}
                                       </span>
                                    </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary">view & edit</a>
                            </td>
                        </tr>    
                        @endforeach
                    </tbody>
                </table>
                </table>
                <div class="mt-3"></div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>