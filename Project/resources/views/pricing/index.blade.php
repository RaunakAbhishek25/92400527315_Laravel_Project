@extends('layouts.app')

@section('title', 'Service Pricing by Garden Size – GardenCare')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div class="fw-medium">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 mb-1">
            <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
            <strong>Please resolve the following pricing errors:</strong>
        </div>
        <ul class="mb-0 small ps-4">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Page Header Card -->
<div class="card-saas p-0 mb-4">
    <div class="card-saas-header flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-leaf-icon" style="width: 38px; height: 38px; font-size: 1.1rem; background-color: #276943;">
                <i class="bi bi-currency-rupee text-white"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-dark">Garden Size Pricing Configuration</h5>
                <small class="text-muted">Configure custom prices (₹) for every service across all four garden/property sizes</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-success">
                <i class="bi bi-calendar2-check me-1"></i> Manage Bookings
            </a>
        </div>
    </div>
</div>

<!-- Info Callout: Historical Preservation & Default Multipliers -->
<div class="alert border-0 shadow-sm rounded-4 mb-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" style="background-color: #edf7f0; color: #163e26;">
    <div class="d-flex align-items-start gap-2">
        <i class="bi bi-shield-check fs-4 text-success mt-1"></i>
        <div class="small">
            <strong class="d-block">Historical Pricing Preserved &amp; Flexible Multipliers</strong>
            Default tier ratios are <strong>1x (Small)</strong>, <strong>1.5x (Medium)</strong>, and <strong>2x (Large)</strong>, with <strong>Price on Inspection</strong> for Commercial properties. Updating prices here applies only to new bookings—existing customer bookings retain their original quoted amounts.
        </div>
    </div>
</div>

<!-- Service Pricing Table Card -->
<div class="card-saas p-0 overflow-hidden">
    <div class="p-3 px-4 bg-light border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="fw-semibold text-dark d-flex align-items-center gap-2">
            <i class="bi bi-sliders text-success"></i> All Services — Four Garden Size Tiers
        </div>
        <span class="badge bg-white text-dark border px-3 py-2 small">
            Leave Commercial blank for <strong>"Price on Inspection"</strong>
        </span>
    </div>

    <div class="table-responsive">
        <table class="table-saas align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" style="min-width: 210px;">Service</th>
                    <th style="min-width: 155px;">Small Garden<br><small class="text-muted fw-normal">(&lt; 500 sq ft) • 1x Base</small></th>
                    <th style="min-width: 155px;">Medium Garden<br><small class="text-muted fw-normal">(500 - 2,000 sq ft) • 1.5x</small></th>
                    <th style="min-width: 155px;">Large Garden / Estate<br><small class="text-muted fw-normal">(&gt; 2,000 sq ft) • 2x</small></th>
                    <th style="min-width: 175px;">Commercial / Institutional<br><small class="text-muted fw-normal">Optional Fixed / Inspection</small></th>
                    <th class="text-center pe-4" style="min-width: 185px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $svc)
                    <tr>
                        <form action="{{ route('pricing.update', $svc) }}" method="POST" id="pricingForm_{{ $svc->id }}">
                            @csrf
                            @method('PATCH')
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                         style="width: 36px; height: 36px; background-color: {{ $svc->icon_bg ?: '#eaf5ed' }}; color: {{ $svc->icon_color ?: '#18442a' }};">
                                        <i class="bi {{ $svc->icon ?: 'bi-flower1' }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark small">{{ $svc->name }}</div>
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ $svc->category }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted">₹</span>
                                    <input type="number" step="0.01" min="0" name="small_price"
                                           class="form-control fw-semibold js-small-price"
                                           value="{{ $svc->getPriceForSize('small') }}" required>
                                </div>
                            </td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted">₹</span>
                                    <input type="number" step="0.01" min="0" name="medium_price"
                                           class="form-control fw-semibold js-medium-price"
                                           value="{{ $svc->getPriceForSize('medium') }}" required>
                                </div>
                            </td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted">₹</span>
                                    <input type="number" step="0.01" min="0" name="large_price"
                                           class="form-control fw-semibold js-large-price"
                                           value="{{ $svc->getPriceForSize('large') }}" required>
                                </div>
                            </td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted">₹</span>
                                    <input type="number" step="0.01" min="0" name="commercial_price"
                                           class="form-control js-commercial-price"
                                           value="{{ $svc->getPriceForSize('commercial') !== null ? $svc->getPriceForSize('commercial') : '' }}"
                                           placeholder="On Inspection">
                                </div>
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            onclick="applyStandardMultipliers('pricingForm_{{ $svc->id }}')"
                                            title="Auto-calculate Medium (1.5x) & Large (2x) from Small base price">
                                        <i class="bi bi-calculator"></i> 1.5x/2x
                                    </button>
                                    <button type="submit" class="btn btn-sm btn-saas-green">
                                        <i class="bi bi-check-lg me-1"></i> Save
                                    </button>
                                </div>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    function applyStandardMultipliers(formId) {
        const form = document.getElementById(formId);
        if (!form) return;
        const row = form.closest('tr');
        const smallInput = row.querySelector('.js-small-price');
        const mediumInput = row.querySelector('.js-medium-price');
        const largeInput = row.querySelector('.js-large-price');

        const base = parseFloat(smallInput.value || '0');
        if (!isNaN(base) && base >= 0) {
            mediumInput.value = (Math.round(base * 1.5 * 100) / 100);
            largeInput.value = (Math.round(base * 2.0 * 100) / 100);
        }
    }
</script>
@endsection
