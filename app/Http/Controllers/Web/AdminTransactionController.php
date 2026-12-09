<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminTransactionController extends Controller
{
    public function index(Request $request)
    {
        if (! Schema::hasTable('payments')) {
            return view('admin.transactions', [
                'payments'     => collect(),
                'orders'       => collect(),
                'methods'      => collect(),
                'stats'        => $this->emptyStats(),
                'hasPayments'  => false,
            ]);
        }

        $query = Payment::query()->with(['order.machine', 'order.customer']);

        if ($request->filled('status') && in_array($request->input('status'), ['pending', 'paid', 'failed', 'refunded'], true)) {
            $query->where('payment_status', $request->input('status'));
        }

        if ($request->filled('method')) {
            $query->where('payment_method', $request->input('method'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($builder) use ($search) {
                $builder->where('transaction_id', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $query
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'         => Payment::count(),
            'paid_today'    => Payment::where('payment_status', 'paid')
                ->whereDate('created_at', today())
                ->sum('amount'),
            'paid_count'    => Payment::where('payment_status', 'paid')->count(),
            'pending_count' => Payment::where('payment_status', 'pending')->count(),
            'refunded'      => Payment::where('payment_status', 'refunded')->sum('amount'),
        ];

        $methods = Payment::query()
            ->select('payment_method')
            ->distinct()
            ->orderBy('payment_method')
            ->pluck('payment_method');

        $orders = Schema::hasTable('orders')
            ? Order::query()
                ->with(['machine', 'customer'])
                ->withCount('orderItems')
                ->latest()
                ->limit(8)
                ->get()
            : collect();

        return view('admin.transactions', [
            'payments'    => $payments,
            'orders'      => $orders,
            'methods'     => $methods,
            'stats'       => $stats,
            'hasPayments' => true,
        ]);
    }

    private function emptyStats(): array
    {
        return [
            'total'         => 0,
            'paid_today'    => 0,
            'paid_count'    => 0,
            'pending_count' => 0,
            'refunded'      => 0,
        ];
    }
}
