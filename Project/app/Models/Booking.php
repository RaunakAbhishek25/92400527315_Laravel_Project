<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    /**
     * Allowed booking statuses.
     */
    public const STATUS_PENDING = 'Pending';
    public const STATUS_ACCEPTED = 'Accepted';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_PICKED_UP = 'in_progress'; // Legacy alias
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_REJECTED = 'Rejected';
    public const STATUS_CANCELLED = 'Cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_ACCEPTED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
        self::STATUS_REJECTED,
    ];

    /**
     * Quotation lifecycle states.
     */
    public const QUOTE_CALCULATED = 'calculated';
    public const QUOTE_PENDING_INSPECTION = 'pending_inspection';
    public const QUOTE_QUOTED = 'quoted';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'service_name',
        'total_amount',
        'is_custom_quote',
        'quotation_status',
        'customer_name',
        'phone_number',
        'preferred_date',
        'garden_size',
        'address',
        'special_instructions',
        'status',
        'admin_notes',
        'cancellation_requested_at',
        'cancellation_reason',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'preferred_date' => 'date',
        'total_amount' => 'decimal:2',
        'is_custom_quote' => 'boolean',
        'cancellation_requested_at' => 'datetime',
    ];

    /**
     * Services selected in this booking (many-to-many via booking_services pivot table).
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'booking_services')
            ->withPivot(['price', 'is_price_on_inspection'])
            ->withTimestamps();
    }

    /**
     * Customer account that owns this booking (if authenticated when created).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Maintenance tasks scheduled for staff from this booking.
     */
    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class)->latest();
    }

    /**
     * Scope a query to search bookings by customer name, phone, service or address.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $cleanTerm = trim($term);

        return $query->where(function (Builder $q) use ($cleanTerm) {
            $q->where('customer_name', 'LIKE', "%{$cleanTerm}%")
              ->orWhere('phone_number', 'LIKE', "%{$cleanTerm}%")
              ->orWhere('service_name', 'LIKE', "%{$cleanTerm}%")
              ->orWhere('address', 'LIKE', "%{$cleanTerm}%")
              ->orWhere('id', 'LIKE', "%{$cleanTerm}%")
              ->orWhereHas('services', function (Builder $sq) use ($cleanTerm) {
                  $sq->where('name', 'LIKE', "%{$cleanTerm}%");
              });
        });
    }

    /**
     * Scope a query to filter bookings by status.
     */
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (blank($status) || strtolower($status) === 'all') {
            return $query;
        }

        // Support 'in_progress', 'In Progress', and legacy 'picked_up'/'Picked Up'
        $clean = strtolower(str_replace([' ', '_', '-'], '', $status));
        if ($clean === 'inprogress' || $clean === 'pickedup') {
            return $query->whereIn('status', ['in_progress', 'In Progress', 'picked_up', 'Picked Up']);
        }

        return $query->where('status', $status);
    }

    /**
     * Human-friendly display label for the status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_IN_PROGRESS, 'In Progress', 'picked_up', 'Picked Up' => 'In Progress',
            default => $this->status,
        };
    }

    /**
     * Human-friendly status badge styling class.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'badge-booking-pending',
            self::STATUS_ACCEPTED => 'badge-booking-accepted',
            self::STATUS_IN_PROGRESS, 'In Progress', 'picked_up', 'Picked Up' => 'badge-booking-inprogress',
            self::STATUS_COMPLETED => 'badge-booking-completed',
            self::STATUS_REJECTED, self::STATUS_CANCELLED => 'badge-booking-rejected',
            default => 'badge-booking-pending',
        };
    }

    /**
     * Whether a customer can submit a cancellation request for this booking.
     */
    public function canRequestCancellation(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_ACCEPTED], true)
            && is_null($this->cancellation_requested_at);
    }

    /**
     * Whether this booking currently has an open cancellation request awaiting admin review.
     */
    public function hasCancellationRequest(): bool
    {
        return !is_null($this->cancellation_requested_at)
            && !in_array($this->status, [self::STATUS_CANCELLED, self::STATUS_REJECTED, self::STATUS_COMPLETED], true);
    }

    /**
     * Bootstrap 5 pill classes guaranteed to render legibly across all portals.
     */
    public function getStatusPillClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::STATUS_ACCEPTED => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            self::STATUS_IN_PROGRESS, 'In Progress', 'picked_up', 'Picked Up' => 'bg-primary-subtle text-primary border border-primary-subtle',
            self::STATUS_COMPLETED => 'bg-success-subtle text-success border border-success-subtle',
            self::STATUS_REJECTED, self::STATUS_CANCELLED => 'bg-danger-subtle text-danger border border-danger-subtle',
            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
        };
    }

    /**
     * Human-friendly garden size label.
     */
    public function getFormattedGardenSizeAttribute(): string
    {
        return match (strtolower((string) $this->garden_size)) {
            'small' => Service::GARDEN_SIZES['small'],
            'medium' => Service::GARDEN_SIZES['medium'],
            'large' => Service::GARDEN_SIZES['large'],
            'commercial' => Service::GARDEN_SIZES['commercial'],
            default => ucfirst((string) $this->garden_size),
        };
    }

    /**
     * Whether this booking is currently awaiting inspection before a fixed quote is issued.
     */
    public function isPendingInspection(): bool
    {
        if ($this->quotation_status === self::QUOTE_PENDING_INSPECTION) {
            return true;
        }

        return strtolower((string) $this->garden_size) === 'commercial'
            && $this->quotation_status !== self::QUOTE_QUOTED
            && (float) $this->total_amount <= 0;
    }

    /**
     * Comma-separated list of all services in this booking.
     */
    public function getServiceSummaryAttribute(): string
    {
        if ($this->relationLoaded('services') && $this->services->isNotEmpty()) {
            return $this->services->pluck('name')->implode(', ');
        }

        if ($this->services()->exists()) {
            return $this->services()->pluck('name')->implode(', ');
        }

        return (string) ($this->service_name ?? 'Garden Service');
    }

    /**
     * Authoritative total booking amount in INR (₹).
     */
    public function getCalculatedTotalAmountAttribute(): float
    {
        if ((float) $this->total_amount > 0) {
            return (float) $this->total_amount;
        }

        if ($this->quotation_status === self::QUOTE_PENDING_INSPECTION) {
            return 0.0;
        }

        if ($this->relationLoaded('services') && $this->services->isNotEmpty()) {
            $nonInspectionSum = $this->services->sum(function (Service $svc) {
                if ($svc->pivot && $svc->pivot->is_price_on_inspection) {
                    return 0.0;
                }
                return (float) ($svc->pivot->price ?? $svc->price);
            });
            if ($nonInspectionSum > 0) {
                return (float) $nonInspectionSum;
            }
        }

        $pivotSum = (float) $this->services()
            ->wherePivot('is_price_on_inspection', false)
            ->sum('booking_services.price');
        if ($pivotSum > 0) {
            return $pivotSum;
        }

        if (!empty($this->service_name) && strtolower((string) $this->garden_size) !== 'commercial') {
            $matchedService = Service::where('name', $this->service_name)
                ->orWhere('slug', $this->service_name)
                ->first();
            if ($matchedService) {
                return (float) ($matchedService->getPriceForSize($this->garden_size ?: 'small') ?? 0.0);
            }
        }

        return 0.0;
    }

    /**
     * Formatted total amount with Indian Rupee symbol (₹) or 'Price on Inspection'.
     */
    public function getFormattedTotalAmountAttribute(): string
    {
        if ($this->isPendingInspection()) {
            return 'Price on Inspection';
        }

        return Service::formatInr($this->calculated_total_amount);
    }
}
