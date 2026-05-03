<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;

$id = $argv[1] ?? null;
if (! $id) {
    echo "Usage: php tmp_check_order_status.php <order_id>\n";
    exit(1);
}

$order = Order::find($id);
if (! $order) {
    echo "Order $id not found\n";
    exit(1);
}

echo "Order $id status={$order->status} payment_status={$order->payment_status}\n";
