<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Garden;
use App\Models\Maintenance;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Store a new multi-service (or single-service) booking request with authoritative size-based pricing.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate(
            [
                'service_ids' => ['required_without:service_name', 'array', 'min:1'],
                'service_ids.*' => ['required', 'integer', 'distinct', 'exists:services,id'],
                'service_name' => ['nullable', 'string', 'max:255'],
                'customer_name' => ['required', 'string', 'min:2', 'max:255'],
                'phone_number' => ['required', 'string', 'min:6', 'max:30'],
                'preferred_date' => ['required', 'date'],
                'garden_size' => ['required', 'string', 'in:small,medium,large,commercial'],
                'address' => ['required', 'string', 'min:3', 'max:500'],
                'special_instructions' => ['nullable', 'string', 'max:2000'],
            ],
            [
                'service_ids.required_without' => 'Please select at least one garden service.',
                'service_ids.required' => 'Please select at least one garden service.',
                'service_ids.min' => 'Please select at least one garden service.',
                'service_ids.*.exists' => 'One or more selected services could not be found.',
                'garden_size.in' => 'Please select a valid garden or property size.',
            ]
        );

        $gardenSize = strtolower(trim($validated['garden_size']));

        // Resolve authoritative Service records from database
        if (!empty($validated['service_ids'])) {
            $selectedServices = Service::whereIn('id', $validated['service_ids'])
                ->where('is_active', true)
                ->orderBy('id')
                ->get();
        } else {
            // Backward-compatible lookup when a single service_name is provided
            $legacyName = trim((string) ($validated['service_name'] ?? ''));
            $selectedServices = Service::where('name', $legacyName)
                ->orWhere('slug', $legacyName)
                ->get();
        }

        if ($selectedServices->isEmpty()) {
            throw ValidationException::withMessages([
                'service_ids' => ['Please select at least one valid garden service.'],
            ]);
        }

        $serviceNamesSummary = $selectedServices->pluck('name')->implode(', ');

        // Calculate authoritative prices on backend based on selected garden size (never trust browser prices)
        $hasPriceOnInspection = false;
        $calculatedTotal = 0.0;
        $pivotData = [];

        foreach ($selectedServices as $service) {
            $unitPrice = $service->getPriceForSize($gardenSize);
            if ($unitPrice === null) {
                $hasPriceOnInspection = true;
                $pivotData[$service->id] = [
                    'price' => 0.00,
                    'is_price_on_inspection' => true,
                ];
            } else {
                $calculatedTotal += $unitPrice;
                $pivotData[$service->id] = [
                    'price' => $unitPrice,
                    'is_price_on_inspection' => false,
                ];
            }
        }

        $calculatedTotal = round($calculatedTotal, 2);
        $isCustomQuote = $hasPriceOnInspection;
        $quotationStatus = $hasPriceOnInspection
            ? Booking::QUOTE_PENDING_INSPECTION
            : Booking::QUOTE_CALCULATED;

        // If pending inspection, don't store a misleading partial/fixed total on booking
        $storedTotalAmount = $hasPriceOnInspection ? 0.00 : $calculatedTotal;

        // Prevent duplicate submissions within the last 5 minutes for same customer, phone, size & services
        $recentDuplicate = Booking::where('customer_name', $validated['customer_name'])
            ->where('phone_number', $validated['phone_number'])
            ->where('garden_size', $gardenSize)
            ->where('service_name', $serviceNamesSummary)
            ->latest()
            ->first();

        if ($recentDuplicate && $recentDuplicate->created_at && $recentDuplicate->created_at->gt(now()->subMinutes(5))) {
            $msg = 'A booking request with identical details was already received recently (Booking #' . $recentDuplicate->id . '). Our team will contact you shortly.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                    'duplicate' => true,
                    'booking' => $recentDuplicate->load('services'),
                ], 422);
            }

            return back()->with('error', $msg)->withInput();
        }

        // Persist single booking record and attach all selected services atomically
        $booking = DB::transaction(function () use (
            $validated,
            $gardenSize,
            $serviceNamesSummary,
            $storedTotalAmount,
            $isCustomQuote,
            $quotationStatus,
            $pivotData
        ): Booking {
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'service_name' => $serviceNamesSummary,
                'total_amount' => $storedTotalAmount,
                'is_custom_quote' => $isCustomQuote,
                'quotation_status' => $quotationStatus,
                'customer_name' => $validated['customer_name'],
                'phone_number' => $validated['phone_number'],
                'preferred_date' => $validated['preferred_date'],
                'garden_size' => $gardenSize,
                'address' => $validated['address'],
                'special_instructions' => $validated['special_instructions'] ?? null,
                'status' => Booking::STATUS_PENDING,
            ]);

            $booking->services()->attach($pivotData);

            return $booking->load('services');
        });

        $formattedTotal = $booking->formatted_total_amount;
        $serviceCount = $booking->services->count();

        if ($booking->isPendingInspection()) {
            $successMessage = "Thank you, {$booking->customer_name}! Your inspection booking request for {$serviceCount} service(s) ({$serviceNamesSummary}) for a {$booking->formatted_garden_size} has been recorded (Booking Ref #{$booking->id}). Our team will provide a custom quotation upon inspection.";
        } else {
            $successMessage = "Thank you, {$booking->customer_name}! Your booking request for {$serviceCount} service(s) ({$serviceNamesSummary}) totaling {$formattedTotal} ({$booking->formatted_garden_size}) has been recorded (Booking Ref #{$booking->id}). Our team will contact you shortly.";
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'booking_id' => $booking->id,
                'garden_size' => $booking->garden_size,
                'formatted_garden_size' => $booking->formatted_garden_size,
                'total_amount' => (float) $booking->total_amount,
                'formatted_total' => $formattedTotal,
                'is_pending_inspection' => $booking->isPendingInspection(),
                'quotation_status' => $booking->quotation_status,
                'services' => $booking->services->map(fn (Service $svc) => [
                    'id' => $svc->id,
                    'name' => $svc->name,
                    'price' => (float) $svc->pivot->price,
                    'is_price_on_inspection' => (bool) $svc->pivot->is_price_on_inspection,
                ])->values(),
                'booking' => $booking,
            ], 201);
        }

        return back()->with('success', $successMessage);
    }

    /**
     * Display all submitted bookings in the protected Admin Panel.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Booking::class);

        $search = $request->query('search');
        $status = $request->query('status');

        $inProgressCount = Booking::whereIn('status', [Booking::STATUS_IN_PROGRESS, 'In Progress', 'picked_up', 'Picked Up'])->count();

        $counts = [
            'all' => Booking::count(),
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'accepted' => Booking::where('status', Booking::STATUS_ACCEPTED)->count(),
            'in_progress' => $inProgressCount,
            'picked_up' => $inProgressCount,
            'completed' => Booking::where('status', Booking::STATUS_COMPLETED)->count(),
            'rejected' => Booking::where('status', Booking::STATUS_REJECTED)->count(),
        ];

        $bookings = Booking::with('services')
            ->search($search)
            ->status($status)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', compact('bookings', 'counts', 'search', 'status'));
    }

    /**
     * Display the specified booking details.
     */
    public function show(Booking $booking): JsonResponse|View
    {
        $this->authorize('view', $booking);

        $booking->load(['services', 'maintenances.garden', 'maintenances.assignedStaff']);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'booking' => $booking,
                'services' => $booking->services,
                'service_summary' => $booking->service_summary,
                'total_amount' => $booking->calculated_total_amount,
                'formatted_total' => $booking->formatted_total_amount,
                'is_pending_inspection' => $booking->isPendingInspection(),
                'quotation_status' => $booking->quotation_status,
                'status_label' => $booking->status_label,
                'formatted_date' => $booking->preferred_date ? $booking->preferred_date->format('M d, Y') : 'N/A',
                'created_date' => $booking->created_at ? $booking->created_at->format('M d, Y h:i A') : 'N/A',
                'formatted_size' => $booking->formatted_garden_size,
            ]);
        }

        $gardens = Garden::orderBy('name')->get();
        $staffUsers = User::where('role', User::ROLE_STAFF)->orderBy('name')->get();

        return view('bookings.show', compact('booking', 'gardens', 'staffUsers'));
    }

    /**
     * Update the status and optional admin notes of a booking.
     */
    public function updateStatus(Request $request, Booking $booking): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $booking);

        $allowedStatuses = [
            Booking::STATUS_PENDING,
            Booking::STATUS_ACCEPTED,
            Booking::STATUS_IN_PROGRESS,
            'In Progress',
            'picked_up',
            'Picked Up',
            Booking::STATUS_COMPLETED,
            Booking::STATUS_CANCELLED,
            Booking::STATUS_REJECTED,
        ];

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', $allowedStatuses)],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldStatus = $booking->status_label;
        $targetStatus = $validated['status'];

        // Normalize In Progress variants to 'in_progress' database value
        $clean = strtolower(str_replace([' ', '_', '-'], '', $targetStatus));
        if ($clean === 'inprogress' || $clean === 'pickedup') {
            $targetStatus = Booking::STATUS_IN_PROGRESS;
        }

        $booking->status = $targetStatus;

        if ($request->has('admin_notes')) {
            $booking->admin_notes = $validated['admin_notes'];
        }

        $booking->save();

        $message = "Booking #{$booking->id} status updated from {$oldStatus} to {$booking->status_label}.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'booking' => $booking->load('services'),
                'status_label' => $booking->status_label,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Confirm or modify a booking's custom quotation (per-service prices and/or total amount).
     */
    public function updateQuotation(Request $request, Booking $booking): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $booking);

        $allowedStatuses = [
            Booking::STATUS_PENDING,
            Booking::STATUS_ACCEPTED,
            Booking::STATUS_IN_PROGRESS,
            'In Progress',
            'picked_up',
            'Picked Up',
            Booking::STATUS_COMPLETED,
            Booking::STATUS_CANCELLED,
            Booking::STATUS_REJECTED,
        ];

        $validated = $request->validate([
            'service_prices' => ['nullable', 'array'],
            'service_prices.*' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'total_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'status' => ['nullable', 'string', 'in:' . implode(',', $allowedStatuses)],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $validated, $booking): void {
            $booking->load('services');
            $servicePricesInput = $validated['service_prices'] ?? [];
            $sumOfServices = 0.0;
            $hasAttachedServices = $booking->services->isNotEmpty();

            if ($hasAttachedServices) {
                foreach ($booking->services as $svc) {
                    $submittedPrice = $servicePricesInput[$svc->id] ?? null;
                    if ($submittedPrice !== null && $submittedPrice !== '') {
                        $numericPrice = round((float) $submittedPrice, 2);
                        $booking->services()->updateExistingPivot($svc->id, [
                            'price' => $numericPrice,
                            'is_price_on_inspection' => false,
                        ]);
                        $sumOfServices += $numericPrice;
                    } else {
                        $sumOfServices += (float) ($svc->pivot->price ?? 0);
                    }
                }
            }

            // Use explicit total_amount override if provided; otherwise sum the quoted service prices
            if (array_key_exists('total_amount', $validated) && $validated['total_amount'] !== null && $validated['total_amount'] !== '') {
                $booking->total_amount = round((float) $validated['total_amount'], 2);
            } elseif ($hasAttachedServices) {
                $booking->total_amount = round($sumOfServices, 2);
            }

            $booking->is_custom_quote = true;
            $booking->quotation_status = Booking::QUOTE_QUOTED;

            if (!empty($validated['status'])) {
                $targetStatus = $validated['status'];
                $clean = strtolower(str_replace([' ', '_', '-'], '', $targetStatus));
                if ($clean === 'inprogress' || $clean === 'pickedup') {
                    $targetStatus = Booking::STATUS_IN_PROGRESS;
                }
                $booking->status = $targetStatus;
            }

            if ($request->has('admin_notes')) {
                $booking->admin_notes = $validated['admin_notes'];
            }

            $booking->save();
        });

        $booking->load('services');
        $message = "Quotation for Booking #BK-{$booking->id} saved ({$booking->formatted_total_amount}).";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'booking' => $booking,
                'formatted_total' => $booking->formatted_total_amount,
                'quotation_status' => $booking->quotation_status,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Schedule a maintenance task from an incoming booking and assign it to a Staff member.
     */
    public function scheduleTask(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('update', $booking);

        $validated = $request->validate([
            'garden_id' => ['required', 'integer', 'exists:gardens,id'],
            'assigned_to' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_STAFF),
            ],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:Watering,Pruning,Fertilizing,Lawn Care,Cleaning,Soil Care'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', 'in:High,Medium,Low'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'update_booking_status' => ['nullable', 'in:keep,Accepted,in_progress'],
        ]);

        $staff = User::findOrFail($validated['assigned_to']);

        DB::transaction(function () use ($validated, $booking): void {
            Maintenance::create([
                'garden_id' => $validated['garden_id'],
                'booking_id' => $booking->id,
                'assigned_to' => $validated['assigned_to'],
                'title' => $validated['title'],
                'category' => $validated['category'],
                'due_date' => $validated['due_date'] ?? $booking->preferred_date?->format('Y-m-d'),
                'priority' => $validated['priority'],
                'status' => 'Pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            $targetStatus = $validated['update_booking_status'] ?? 'keep';
            if ($targetStatus === 'Accepted' || $targetStatus === 'in_progress') {
                $booking->status = $targetStatus;
                $booking->save();
            }
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', "Maintenance task scheduled for Booking #BK-{$booking->id} and assigned to {$staff->name}.");
    }

    /**
     * Remove the specified booking from the database.
     */
    public function destroy(Booking $booking): JsonResponse|RedirectResponse
    {
        $this->authorize('delete', $booking);

        $id = $booking->id;
        $customer = $booking->customer_name;
        $booking->delete();

        $message = "Booking #{$id} ({$customer}) was successfully deleted.";

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
