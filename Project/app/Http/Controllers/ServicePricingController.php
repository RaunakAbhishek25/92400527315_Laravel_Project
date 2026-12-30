<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServicePricingController extends Controller
{
    /**
     * Display configurable pricing controls for all four garden sizes across all services.
     */
    public function index(): View
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Unauthorized access.');

        $services = Service::orderBy('id')->get();
        $gardenSizes = Service::GARDEN_SIZES;

        return view('pricing.index', compact('services', 'gardenSizes'));
    }

    /**
     * Update custom garden-size pricing for a specific service.
     * Historical booking prices in booking_services and bookings remain completely untouched.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Unauthorized access.');

        $validated = $request->validate([
            'small_price' => ['required', 'numeric', 'min:0', 'max:999999'],
            'medium_price' => ['required', 'numeric', 'min:0', 'max:999999'],
            'large_price' => ['required', 'numeric', 'min:0', 'max:999999'],
            'commercial_price' => ['nullable', 'numeric', 'min:0', 'max:999999'],
        ]);

        DB::transaction(function () use ($validated, $service): void {
            $smallPrice = round((float) $validated['small_price'], 2);
            $mediumPrice = round((float) $validated['medium_price'], 2);
            $largePrice = round((float) $validated['large_price'], 2);
            $commercialPrice = isset($validated['commercial_price']) && $validated['commercial_price'] !== ''
                ? round((float) $validated['commercial_price'], 2)
                : null;

            $service->update([
                'price' => $smallPrice,
                'small_price' => $smallPrice,
                'medium_price' => $mediumPrice,
                'large_price' => $largePrice,
                'commercial_price' => $commercialPrice,
                'pricing_estimate' => Service::formatInr($smallPrice) . ' base (Small)',
            ]);
        });

        return back()->with('success', "Updated size-based pricing for \"{$service->name}\". Historical bookings remain preserved.");
    }
}
