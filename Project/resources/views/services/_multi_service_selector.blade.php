@php
    $colClass = ($columns ?? 1) === 2 ? 'col-sm-6' : 'col-12';
@endphp

<div class="mb-3 multi-service-picker" data-prefix="{{ $prefix }}">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label small fw-semibold text-dark mb-0">
            Select Services <span class="text-danger">*</span>
        </label>
        <span class="text-muted" style="font-size: 0.72rem;">Prices adjust by garden size</span>
    </div>

    <div class="{{ ($columns ?? 1) === 2 ? 'row g-2' : 'multi-svc-scroll d-flex flex-column gap-2' }}">
        @foreach($bookableServices as $svc)
            @php
                $isChecked = $svc->slug === $currentServiceSlug;
                $smallPrice = $svc->getPriceForSize('small');
                $mediumPrice = $svc->getPriceForSize('medium');
                $largePrice = $svc->getPriceForSize('large');
                $commercialPrice = $svc->getPriceForSize('commercial');
            @endphp
            <div class="{{ $colClass }}">
                <label class="multi-svc-option {{ $isChecked ? 'selected' : '' }}" for="{{ $prefix }}_service_{{ $svc->id }}">
                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                        <input type="checkbox"
                               class="form-check-input multi-svc-checkbox mt-0 flex-shrink-0"
                               name="service_ids[]"
                               value="{{ $svc->id }}"
                               id="{{ $prefix }}_service_{{ $svc->id }}"
                               data-name="{{ $svc->name }}"
                               data-price="{{ (float) $smallPrice }}"
                               data-price-small="{{ (float) $smallPrice }}"
                               data-price-medium="{{ (float) $mediumPrice }}"
                               data-price-large="{{ (float) $largePrice }}"
                               data-price-commercial="{{ $commercialPrice !== null ? (float) $commercialPrice : '' }}"
                               {{ $isChecked ? 'checked' : '' }}>
                        <span class="multi-svc-name text-truncate">{{ $svc->name }}</span>
                    </div>
                    <span class="multi-svc-price flex-shrink-0 js-option-price">{{ \App\Models\Service::formatInr($mediumPrice) }}</span>
                </label>
            </div>
        @endforeach
    </div>

    <!-- Live Selected Services Breakdown & Size-Based Total INR Amount -->
    <div class="booking-price-summary mt-2" id="{{ $prefix }}PriceSummary">
        <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-1">
            <span class="small fw-semibold text-dark">
                <i class="bi bi-receipt-cutoff text-success me-1"></i> Selected Services
            </span>
            <div class="d-flex align-items-center gap-1">
                <span class="badge bg-white text-success border border-success border-opacity-25 rounded-pill js-size-tier-badge" style="font-size: 0.68rem;">
                    Medium
                </span>
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill js-selected-badge">
                    1 Selected
                </span>
            </div>
        </div>
        <div class="js-selected-list small mb-2"></div>
        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-success border-opacity-25">
            <span class="fw-bold text-dark small js-total-label">Estimated Total</span>
            <span class="fw-bold text-success fs-5 js-total-amount">₹0</span>
        </div>
        <div class="small text-muted mt-1 d-none js-inspection-note" style="font-size: 0.72rem; line-height: 1.35;">
            <i class="bi bi-info-circle text-success me-1"></i>Commercial &amp; institutional sites are quoted individually after on-site inspection. Submit your request to schedule an assessment.
        </div>
    </div>
</div>
