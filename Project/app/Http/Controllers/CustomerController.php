<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Show the customer dashboard with personal booking summary and quick booking access.
     */
    public function dashboard(): View
    {
        $user = Auth::user();
        $recentBookings = $user->bookings()
            ->with('services')
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total' => $user->bookings()->count(),
            'pending' => $user->bookings()->where('status', Booking::STATUS_PENDING)->count(),
            'active' => $user->bookings()->whereIn('status', [Booking::STATUS_ACCEPTED, Booking::STATUS_IN_PROGRESS, 'In Progress'])->count(),
            'completed' => $user->bookings()->where('status', Booking::STATUS_COMPLETED)->count(),
        ];

        $services = Service::where('is_active', true)->orderBy('id')->get();

        return view('customer.dashboard', compact('user', 'recentBookings', 'stats', 'services'));
    }

    /**
     * Display paginated list of bookings owned by the authenticated customer.
     */
    public function bookings(Request $request): View
    {
        $user = Auth::user();
        $query = $user->bookings()->with('services')->latest();

        if ($request->filled('status') && in_array($request->status, Booking::STATUSES, true)) {
            $query->status($request->status);
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('customer.bookings', compact('user', 'bookings'));
    }

    /**
     * Show a single booking owned by the authenticated customer (IDOR protected).
     */
    public function showBooking(Booking $booking): View
    {
        $this->authorize('view', $booking);

        $booking->load('services');

        return view('customer.booking-show', compact('booking'));
    }

    /**
     * Submit a cancellation request for an eligible pending or accepted booking.
     */
    public function requestCancellation(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('requestCancellation', $booking);

        if (!$booking->canRequestCancellation()) {
            return back()->with('error', 'Cancellation requests can only be submitted once for Pending or Accepted bookings.');
        }

        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $booking->cancellation_requested_at = now();
        $booking->cancellation_reason = trim($validated['cancellation_reason']);
        $booking->save();

        return back()->with('success', "Cancellation request for Booking #BK-{$booking->id} has been submitted for Admin review.");
    }

    /**
     * Display dedicated Booking History archive (Completed, Cancelled, and Rejected bookings).
     */
    public function history(Request $request): View
    {
        $user = Auth::user();
        $pastStatuses = [Booking::STATUS_COMPLETED, Booking::STATUS_CANCELLED, Booking::STATUS_REJECTED];

        $query = $user->bookings()
            ->with('services')
            ->whereIn('status', $pastStatuses)
            ->latest();

        if ($request->filled('status') && in_array($request->status, $pastStatuses, true)) {
            $query->where('status', $request->status);
        }

        $historyBookings = $query->paginate(10)->withQueryString();

        $summary = [
            'completed' => $user->bookings()->where('status', Booking::STATUS_COMPLETED)->count(),
            'cancelled' => $user->bookings()->whereIn('status', [Booking::STATUS_CANCELLED, Booking::STATUS_REJECTED])->count(),
            'total_spent' => (float) $user->bookings()->where('status', Booking::STATUS_COMPLETED)->sum('total_amount'),
        ];

        return view('customer.history', compact('user', 'historyBookings', 'summary'));
    }

    /**
     * Show editable Customer Profile & Change Password page.
     */
    public function editProfile(): View
    {
        $user = Auth::user();
        return view('customer.profile', compact('user'));
    }

    /**
     * Update Customer account details (name, phone, default address). Role cannot be modified.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'phone' => ['nullable', 'string', 'min:6', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->name = trim($validated['name']);
        $user->phone = isset($validated['phone']) ? trim($validated['phone']) : null;
        $user->address = isset($validated['address']) ? trim($validated['address']) : null;
        $user->save();

        return back()->with('success', 'Your profile details have been updated.');
    }

    /**
     * Change the authenticated customer's password after verifying current password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->letters()->mixedCase()->numbers(),
            ],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        return back()->with('success', 'Your password has been changed successfully.');
    }
}
