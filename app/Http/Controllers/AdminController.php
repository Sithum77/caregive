<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Caregiver;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the Admin Dashboard with metrics and management tables.
     */
    public function dashboard(): View
    {
        $stats = [
            'caregivers' => Caregiver::count(),
            'products' => Product::count(),
            'bookings' => Booking::count(),
            'orders' => Order::count(),
        ];

        $caregivers = Caregiver::latest()->get();
        $products = Product::latest()->get();
        $bookings = Booking::with(['caregiver', 'user'])->latest()->get();
        $orders = Order::with(['user', 'items'])->latest()->get();

        return view('admin.dashboard', compact('stats', 'caregivers', 'products', 'bookings', 'orders'));
    }

    /**
     * Update a booking's status.
     */
    public function updateBookingStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Booking::STATUSES)],
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', "Booking #{$booking->id} status updated to {$validated['status']}.");
    }

    /**
     * Update an order's status.
     */
    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', "Order #{$order->id} status updated to {$validated['status']}.");
    }
}
