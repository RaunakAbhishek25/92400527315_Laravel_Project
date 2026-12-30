<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Booking $booking): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Prevent IDOR: customers can only inspect bookings belonging to their user account
        return $user->isCustomer() && $booking->user_id !== null && (int) $booking->user_id === (int) $user->id;
    }

    public function update(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }

    public function requestCancellation(User $user, Booking $booking): bool
    {
        return $user->isCustomer() && $booking->user_id !== null && (int) $booking->user_id === (int) $user->id;
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }
}
