<?php

namespace App\Http\Controllers;

    use App\Models\Product;
    use App\Models\Order;
    use Carbon\Carbon;
    use Illuminate\Http\Request;

    class AdminController extends Controller
    {
        public function dashboard()
        {
            $productCount = Product::count();
            $orderCount = Order::count();
            $revenue = Order::where('payment_status', 'paid')->sum('total_number');
            return view('admin.dashboard', compact('productCount', 'orderCount', 'revenue'));
        }
        public function salesReport(Request $request)
        {
            $query = Order::query();
            $period = $request->get('period', 'all');
            $date = $request->get('date', now()->format('Y-m-d'));
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');

            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
                $title = "Sales Report ({$startDate} - {$endDate})";
            } else {
                switch ($period) {
                    case 'daily':
                        $query->whereDate('created_at', $date);
                        $title = "Daily Sales Report (".Carbon::parse($date)->format('Y-m-d').")";
                        break;
                    case 'weekly':
                        $startOfWeek = Carbon::parse($date)->startOfWeek();
                        $endOfWeek = Carbon::parse($date)->endOfWeek();
                        $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
                        $title = "Weekly Sales Report (". $startOfWeek->format('Y-m-d'). "-" . " to " . $endOfWeek->format('Y-m-d') .")";
                        break;
                    case 'monthly':
                        $query->whereMonth('created_at', Carbon::parse($date)->month)
                            ->whereYear('created_at', Carbon::parse($date)->year);
                        $title = "Monthly Sales Report (".Carbon::parse($date)->format('F Y').")";
                        break;
                    default:
                        $title = "All Sales Report";
                        break;
                }
            }

            $reportQuery = clone $query;

            $totalRevenue = (clone $reportQuery)
                ->where('status', '!=', 'cancelled')
                ->sum('total_number');

            $totalProductsSold = \App\Models\OrderItem::whereIn('order_id', (clone $reportQuery)->pluck('id'))
                ->sum('quantity');

            $successOrders = (clone $reportQuery)->where('status', 'completed')->count();

            $orders = $query->orderBy('created_at', 'desc')
                ->paginate(15)
                ->withQueryString();

            $totalOrders = $orders->total();

            return view('admin.sales.index', compact(
                'orders',
                'totalOrders',
                'totalRevenue',
                'totalProductsSold',
                'successOrders',
                'period',
                'date',
                'startDate',
                'endDate',
                'title'
            ));
        }
    }
