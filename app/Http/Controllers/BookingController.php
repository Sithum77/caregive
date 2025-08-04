<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Caregiver;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Show the caregiver booking form with caregivers from the database.
     */
    public function create(Request $request): View
    {
        $caregivers = Caregiver::orderBy('name')->get();
        $selectedCaregiverId = $request->query('caregiver_id');

        return view('booking', compact('caregivers', 'selectedCaregiverId'));
    }

    /**
     * Validate and store a caregiver booking request.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'caregiver_id' => ['nullable', 'exists:caregivers,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'district' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'patient_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'age' => ['required', 'integer', 'min:0', 'max:130'],
            'report' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'date' => ['required', 'date'],
            'time' => ['required', 'string', 'max:20'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $reportPath = null;
        if ($request->hasFile('report')) {
            $reportPath = $request->file('report')->store('reports', 'public');
        }

        Booking::create([
            'user_id' => Auth::id(),
            'caregiver_id' => $validated['caregiver_id'] ?? null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'district' => $validated['district'],
            'state' => $validated['state'],
            'patient_name' => $validated['patient_name'],
            'gender' => $validated['gender'],
            'age' => $validated['age'],
            'report_path' => $reportPath,
            'preferred_date' => $validated['date'],
            'preferred_time' => $validated['time'],
            'message' => $validated['message'] ?? null,
            'status' => 'Pending',
        ]);

        if (Auth::check()) {
            return redirect()
                ->route('dashboard')
                ->with('success', 'Your caregiver booking request has been submitted!');
        }

        return back()->with('success', 'Your caregiver booking request has been submitted!');
    }

    /**
     * Display the authenticated customer's dashboard with bookings and orders.
     */
    public function dashboard(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $bookings = Booking::with('caregiver')
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })
            ->latest()
            ->get();

        $orders = Order::with('items')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard', compact('user', 'bookings', 'orders'));
    }
}
