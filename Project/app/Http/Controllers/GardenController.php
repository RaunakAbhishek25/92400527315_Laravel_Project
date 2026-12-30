<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Garden;
use App\Models\Service;
use App\Services\GardenServiceCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GardenController extends Controller
{
    /**
     * Display the public botanical landing page.
     */
    public function home(): View
    {
        $featuredGardens = Garden::latest()->take(4)->get();
        $services = GardenServiceCatalog::all();
        return view('home', compact('featuredGardens', 'services'));
    }

    /**
     * Display the dynamic service details page.
     */
    public function serviceShow(string $slug): View
    {
        $service = GardenServiceCatalog::findOrFail($slug);
        $allServices = GardenServiceCatalog::all();
        $relatedServices = GardenServiceCatalog::getRelated($service['slug'], 3);
        $bookableServices = Service::active()->orderBy('id')->get();

        // Sync live DB price into $service if present
        $currentDbService = $bookableServices->firstWhere('slug', $service['slug']);
        if ($currentDbService) {
            $service['id'] = $currentDbService->id;
            $service['price'] = (float) $currentDbService->price;
            $service['pricing_estimate'] = $currentDbService->pricing_estimate ?: ($currentDbService->formatted_price . ' / session');
        }

        return view('services.show', compact('service', 'allServices', 'relatedServices', 'bookableServices'));
    }

    /**
     * Display the executive dashboard with counts and recent gardens.
     */
    public function dashboard(): View
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Unauthorized access.');

        $totalGardens = Garden::count();
        $activeGardens = Garden::where('status', 'active')->count();
        $inactiveGardens = Garden::where('status', 'inactive')->count();
        $totalAcres = Garden::sum('size');
        $recentGardens = Garden::latest()->take(5)->get();
        $totalTasks = \App\Models\Maintenance::where('status', '!=', 'Completed')->count();
        $completedTasks = \App\Models\Maintenance::where('status', 'Completed')->count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'Pending')->count();
        $recentBookings = Booking::with('services')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalGardens',
            'activeGardens',
            'inactiveGardens',
            'totalAcres',
            'recentGardens',
            'totalTasks',
            'completedTasks',
            'totalBookings',
            'pendingBookings',
            'recentBookings'
        ));
    }

    /**
     * Display the maintenance schedule and task tracker.
     */
    public function maintenance(): View
    {
        $gardens = Garden::all();
        return view('maintenance.index', compact('gardens'));
    }

    /**
     * Display a paginated listing of gardens with optional search query.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Garden::class);

        $search = $request->query('search');

        $gardens = Garden::query()
            ->search($search)
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('gardens.index', compact('gardens', 'search'));
    }

    /**
     * Show the form for creating a new garden record.
     */
    public function create(): View
    {
        $this->authorize('create', Garden::class);

        $garden = new Garden();
        return view('gardens.create', compact('garden'));
    }

    /**
     * Store a newly created garden in the MySQL database.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Garden::class);

        $validated = $this->validateGarden($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeSecureGardenImage($request);
        }

        $garden = Garden::create($validated);

        return redirect()
            ->route('gardens.show', $garden)
            ->with('success', 'Garden "' . $garden->name . '" has been successfully registered!');
    }

    /**
     * Display the specified garden's complete details.
     */
    public function show(Garden $garden): View
    {
        $this->authorize('view', $garden);

        return view('gardens.show', compact('garden'));
    }

    /**
     * Show the form for editing the specified garden.
     */
    public function edit(Garden $garden): View
    {
        $this->authorize('update', $garden);

        return view('gardens.edit', compact('garden'));
    }

    /**
     * Update the specified garden in MySQL storage.
     */
    public function update(Request $request, Garden $garden): RedirectResponse
    {
        $this->authorize('update', $garden);

        $validated = $this->validateGarden($request);

        if ($request->hasFile('image')) {
            // Delete previously uploaded photo if present
            if ($garden->image && Storage::disk('public')->exists($garden->image)) {
                Storage::disk('public')->delete($garden->image);
            }
            $validated['image'] = $this->storeSecureGardenImage($request);
        }

        $garden->update($validated);

        return redirect()
            ->route('gardens.show', $garden)
            ->with('success', 'Garden "' . $garden->name . '" was updated successfully!');
    }

    /**
     * Remove the specified garden and its associated image from storage.
     */
    public function destroy(Garden $garden): RedirectResponse
    {
        $this->authorize('delete', $garden);

        $gardenName = $garden->name;

        // Clean up stored image file if exists
        if ($garden->image && Storage::disk('public')->exists($garden->image)) {
            Storage::disk('public')->delete($garden->image);
        }

        $garden->delete();

        return redirect()
            ->route('gardens.index')
            ->with('success', 'Garden "' . $gardenName . '" was permanently removed.');
    }

    /**
     * Shared garden validation including strict MIME, extension, and size checks for uploads.
     *
     * @return array<string, mixed>
     */
    protected function validateGarden(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'size' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:active,inactive'],
            'image' => [
                'nullable',
                'file',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
        ]);
    }

    /**
     * Store uploaded garden image using a validated extension and randomized hashed filename.
     */
    protected function storeSecureGardenImage(Request $request): string
    {
        $file = $request->file('image');
        $extension = strtolower((string) $file->getClientOriginalExtension());
        if (!in_array($extension, ['jpeg', 'jpg', 'png', 'webp'], true) || !$file->isValid()) {
            abort(422, 'Invalid image upload.');
        }

        return $file->store('gardens', 'public');
    }
}
