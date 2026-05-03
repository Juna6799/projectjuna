<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sales Report - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('admin.sidebar')
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Sales Report</h2>
            <button onclick="window.print()" class="btn btn-outline-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div>
                    <h3>Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
                    <p>Total Revenue</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-cart-check"></i>
                </div>
                <div>
                    <h3>{{ $totalOrders ?? 0 }}</h3>
                    <p>Total Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <h3>{{ $totalProductsSold ?? 0 }}</h3>
                    <p>Products Sold</p>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('admin.sales.report') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label>Period</label>
                        <select name="period" class="form-select" onchange="this.form.submit()">
                            <option value="all" {{$period == 'all' ? 'selected' : ''}}>All Time</option>
                            <option value="daily" {{$period == 'daily' ? 'selected' : ''}}>Today</option>
                            <option value="weekly" {{$period == 'weekly' ? 'selected' : ''}}>This Week</option>
                            <option value="monthly" {{$period == 'monthly' ? 'selected' : ''}}>This Month</option>
                        </select>
                    </div>
                    @if ($period !='all')
                        <div class="col-md-3">
                            <label>SELECT DATA</label>
                            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                        </div>
                    @endif
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">FILTER</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="table-container">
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
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->order_number }}</strong></td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->user->name ?? 'N/A' }}</td>
                            <td>Rp {{ number_format($order->total_number, 0, ',', '.') }}</td>
                            <td class="text-uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</td>
                            <td>
                                <span class="badge badge-status status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <h4>No Orders Found</h4>
                                    <p>No orders found for the selected period.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>