<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    private const STATUSES = [
        'pending',
        'approved',
        'shipped',
        'delivered',
        'cancelled',
    ];

    public function index(Request $request)
    {
        $query = Order::query()->with('user')->latest();

        if ($request->filled('q')) {
            $q = trim((string) $request->query('q'));
            $query->where(function ($builder) use ($q) {
                $builder->where('order_number', 'like', '%' . $q . '%')
                    ->orWhere('billing_name', 'like', '%' . $q . '%')
                    ->orWhere('billing_email', 'like', '%' . $q . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->query('payment_status'));
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'items.size']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', self::STATUSES)],
            'shipping_tracking_number' => ['nullable', 'string', 'max:190'],
        ]);

        $nextStatus = $validated['status'];
        $tracking = trim((string) ($validated['shipping_tracking_number'] ?? ''));

        if ($nextStatus === 'shipped' && $tracking === '') {
            return back()
                ->withInput()
                ->withErrors(['shipping_tracking_number' => 'Kargoya alındı durumuna geçmek için takip numarası zorunludur.']);
        }

        $order->status = $nextStatus;

        if ($nextStatus === 'approved' && !$order->approved_at) {
            $order->approved_at = now();
        }

        if ($nextStatus === 'shipped') {
            $order->shipping_tracking_number = $tracking;
            if (!$order->shipped_at) {
                $order->shipped_at = now();
            }
        }

        if ($nextStatus === 'delivered' && !$order->delivered_at) {
            $order->delivered_at = now();
        }

        if ($nextStatus === 'cancelled') {
            $order->shipping_tracking_number = $order->shipping_tracking_number ?: null;
        }

        $order->save();

        $recipients = collect([
            $order->billing_email,
            $order->user?->email,
        ])
            ->filter(fn ($email) => is_string($email) && trim($email) !== '')
            ->map(fn ($email) => trim($email))
            ->unique()
            ->values();

        foreach ($recipients as $email) {
            Mail::to($email)->send(new OrderStatusUpdatedMail($order));
        }

        return back()->with('success', 'Sipariş durumu güncellendi ve bilgilendirme e-postası gönderildi.');
    }
}

