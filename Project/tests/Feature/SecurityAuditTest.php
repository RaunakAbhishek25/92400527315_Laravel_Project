<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Garden;
use App\Models\Maintenance;
use App\Models\Service;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('throttle');
    }

    public function test_insecure_preview_routes_are_removed(): void
    {
        $this->get('/preview-dashboard')->assertStatus(404);
        $this->get('/preview-gardens-create')->assertStatus(404);
    }

    public function test_unauthenticated_users_are_redirected_from_all_protected_portals(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('gardens.index'))->assertRedirect(route('login'));
        $this->get(route('maintenance.index'))->assertRedirect(route('login'));
        $this->get(route('bookings.index'))->assertRedirect(route('login'));
        $this->get(route('pricing.index'))->assertRedirect(route('login'));
        $this->get(route('customer.dashboard'))->assertRedirect(route('login'));
        $this->get(route('customer.bookings.index'))->assertRedirect(route('login'));
        $this->get(route('staff.tasks.index'))->assertRedirect(route('login'));
    }

    public function test_role_based_access_control_enforces_http_403_isolation(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $staff = User::factory()->staff()->create();

        // Customer cannot access Admin or Staff routes
        $this->actingAs($customer)->get(route('dashboard'))->assertStatus(403);
        $this->actingAs($customer)->get(route('gardens.index'))->assertStatus(403);
        $this->actingAs($customer)->get(route('bookings.index'))->assertStatus(403);
        $this->actingAs($customer)->get(route('pricing.index'))->assertStatus(403);
        $this->actingAs($customer)->get(route('staff.tasks.index'))->assertStatus(403);
        $this->actingAs($customer)->get(route('customer.dashboard'))->assertStatus(200);

        // Staff cannot access Admin or Customer routes
        $this->actingAs($staff)->get(route('dashboard'))->assertStatus(403);
        $this->actingAs($staff)->get(route('gardens.index'))->assertStatus(403);
        $this->actingAs($staff)->get(route('maintenance.index'))->assertStatus(403);
        $this->actingAs($staff)->get(route('customer.dashboard'))->assertStatus(403);
        $this->actingAs($staff)->get(route('staff.tasks.index'))->assertStatus(200);

        // Admin accesses Admin routes
        $this->actingAs($admin)->get(route('dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('gardens.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('maintenance.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('bookings.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('pricing.index'))->assertStatus(200);
    }

    public function test_public_registration_always_assigns_customer_role_and_prevents_privilege_escalation(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Malicious Escalator',
            'email' => 'customer.new@example.com',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('customer.dashboard'));

        $user = User::where('email', 'customer.new@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertTrue(Hash::check('StrongPass123!', $user->password));

        // Ensure mass assignment on User::create cannot set role to admin
        $massAssigned = User::create([
            'name' => 'Mass Test',
            'email' => 'mass@example.com',
            'password' => Hash::make('StrongPass123!'),
            'role' => User::ROLE_ADMIN,
        ]);
        $massAssigned->refresh();
        $this->assertNotEquals(User::ROLE_ADMIN, $massAssigned->role);
    }

    public function test_login_page_does_not_expose_hardcoded_credentials_or_demo_secrets(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertDontSee('admin123');
        $response->assertDontSee('fillAdminCredentials');
        $response->assertDontSee('showForgotInfo');
    }

    public function test_login_regenerates_session_logout_invalidates_and_errors_are_generic(): void
    {
        $user = User::factory()->customer()->create([
            'email' => 'verified.customer@example.com',
            'password' => Hash::make('SecurePass123'),
        ]);

        // Test generic error message regardless of whether email exists
        $resUnknown = $this->from(route('login'))->post(route('login.post'), [
            'email' => 'nonexistent@example.com',
            'password' => 'WrongPass1',
        ]);
        $resUnknown->assertSessionHasErrors('email');
        $errUnknown = session('errors')->first('email');

        $resWrongPass = $this->from(route('login'))->post(route('login.post'), [
            'email' => 'verified.customer@example.com',
            'password' => 'WrongPass1',
        ]);
        $resWrongPass->assertSessionHasErrors('email');
        $errWrongPass = session('errors')->first('email');

        $this->assertSame($errUnknown, $errWrongPass);

        // Successful login regenerates session ID
        RateLimiter::clear('verified.customer@example.com|127.0.0.1');
        $this->get(route('login'));
        $beforeSessionId = session()->getId();

        $loginRes = $this->post(route('login.post'), [
            'email' => 'verified.customer@example.com',
            'password' => 'SecurePass123',
        ]);
        $loginRes->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotEquals($beforeSessionId, session()->getId());

        // Logout invalidates session
        $loggedInId = session()->getId();
        $logoutRes = $this->post(route('logout'));
        $logoutRes->assertRedirect(route('home'));
        $this->assertGuest();
        $this->assertNotEquals($loggedInId, session()->getId());
    }

    public function test_login_rate_limiting_blocks_after_five_failed_attempts(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'ratelimit@example.com',
            'password' => Hash::make('CorrectPass1'),
        ]);

        $key = 'ratelimit@example.com|127.0.0.1';
        RateLimiter::clear($key);

        for ($i = 1; $i <= 5; $i++) {
            $res = $this->from(route('login'))->post(route('login.post'), [
                'email' => 'ratelimit@example.com',
                'password' => 'WrongPassword',
            ]);
            $res->assertStatus(302);
        }

        // 6th attempt must be blocked with 429 Too Many Requests
        $blocked = $this->from(route('login'))->post(route('login.post'), [
            'email' => 'ratelimit@example.com',
            'password' => 'WrongPassword',
        ]);
        $blocked->assertStatus(429);
        $blocked->assertSessionHasErrors('email');
    }

    public function test_forgot_and_reset_password_flow_works_with_single_use_tokens_and_strong_passwords(): void
    {
        Notification::fake();

        $user = User::factory()->customer()->create([
            'email' => 'recover@example.com',
            'password' => Hash::make('OldPass123'),
        ]);

        $this->get(route('password.request'))->assertStatus(200);

        $requestRes = $this->post(route('password.email'), [
            'email' => 'recover@example.com',
        ]);
        $requestRes->assertSessionHas('status');

        $capturedToken = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use (&$capturedToken) {
            $capturedToken = $notification->token;
            return true;
        });

        $this->assertNotNull($capturedToken);

        $this->get(route('password.reset', ['token' => $capturedToken, 'email' => 'recover@example.com']))
            ->assertStatus(200);

        // Weak password rejected
        $weakRes = $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => 'recover@example.com',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ]);
        $weakRes->assertSessionHasErrors('password');

        // Strong password accepted
        $resetRes = $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => 'recover@example.com',
            'password' => 'NewSecurePass99',
            'password_confirmation' => 'NewSecurePass99',
        ]);
        $resetRes->assertRedirect(route('login'));

        $user->refresh();
        $this->assertTrue(Hash::check('NewSecurePass99', $user->password));

        // Token is single-use and cannot be reused
        $reuseRes = $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => 'recover@example.com',
            'password' => 'AnotherPass99',
            'password_confirmation' => 'AnotherPass99',
        ]);
        $reuseRes->assertSessionHasErrors('email');
    }

    public function test_idor_protection_on_customer_bookings_and_staff_tasks(): void
    {
        $customerOne = User::factory()->customer()->create();
        $customerTwo = User::factory()->customer()->create();
        $service = Service::where('slug', 'plant-care')->firstOrFail();

        $bookingOne = Booking::create([
            'user_id' => $customerOne->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'customer_name' => 'Customer One',
            'phone_number' => '9876543210',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'garden_size' => 'small',
            'address' => '12 Green Way',
            'status' => 'Pending',
            'total_amount' => 499.00,
        ]);

        // Owner can view own booking on dashboard, bookings list, and details page with full service/size/status
        $this->actingAs($customerOne)
            ->get(route('customer.dashboard'))
            ->assertStatus(200)
            ->assertSee($service->name)
            ->assertSee('Small Garden')
            ->assertSee('Pending');

        $this->actingAs($customerOne)
            ->get(route('customer.bookings.index'))
            ->assertStatus(200)
            ->assertSee($service->name)
            ->assertSee('Small Garden')
            ->assertSee('In Progress')
            ->assertSee('bg-warning-subtle')
            ->assertSee('Pending');

        $this->actingAs($customerOne)
            ->get(route('customer.bookings.show', $bookingOne))
            ->assertStatus(200)
            ->assertSee($service->name)
            ->assertSee('Small Garden')
            ->assertSee('Pending');

        // Another customer gets 403
        $this->actingAs($customerTwo)
            ->get(route('customer.bookings.show', $bookingOne))
            ->assertStatus(403);

        // Staff IDOR check
        $staffOne = User::factory()->staff()->create();
        $staffTwo = User::factory()->staff()->create();
        $garden = Garden::factory()->create();

        $taskForOne = Maintenance::create([
            'garden_id' => $garden->id,
            'assigned_to' => $staffOne->id,
            'title' => 'Trim Hedges',
            'category' => 'Pruning',
            'due_date' => now()->addDay()->format('Y-m-d'),
            'priority' => 'Medium',
            'status' => 'Pending',
        ]);

        // Assigned staff can update status
        $this->actingAs($staffOne)
            ->patch(route('staff.tasks.updateStatus', $taskForOne), ['status' => 'In Progress'])
            ->assertRedirect();
        $this->assertDatabaseHas('maintenances', ['id' => $taskForOne->id, 'status' => 'In Progress']);

        // Unassigned / other staff gets 403
        $this->actingAs($staffTwo)
            ->patch(route('staff.tasks.updateStatus', $taskForOne), ['status' => 'Completed'])
            ->assertStatus(403);
    }

    public function test_security_headers_and_file_upload_validation(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $homeRes = $this->get(route('home'));
        $homeRes->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $homeRes->assertHeader('X-Content-Type-Options', 'nosniff');
        $homeRes->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Reject invalid non-image file upload (e.g., .php or .txt)
        $badFile = UploadedFile::fake()->create('exploit.php', 10, 'application/x-php');

        $uploadRes = $this->actingAs($admin)->post(route('gardens.store'), [
            'name' => 'Botanical Test Garden',
            'location' => 'North Wing',
            'area_size' => 1200,
            'soil_type' => 'Loamy',
            'watering_schedule' => 'Daily',
            'status' => 'active',
            'image' => $badFile,
        ]);

        $uploadRes->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('gardens', ['name' => 'Botanical Test Garden']);
    }

    public function test_admin_can_manage_staff_accounts_and_non_admins_are_blocked(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $existingStaff = User::factory()->staff()->create();

        // Customer and existing staff cannot access /staff-management
        $this->actingAs($customer)->get(route('admin.staff.index'))->assertStatus(403);
        $this->actingAs($customer)->post(route('admin.staff.store'), [])->assertStatus(403);
        $this->actingAs($existingStaff)->get(route('admin.staff.index'))->assertStatus(403);
        $this->actingAs($existingStaff)->delete(route('admin.staff.destroy', $existingStaff))->assertStatus(403);

        // Admin views staff page
        $this->actingAs($admin)->get(route('admin.staff.index'))->assertStatus(200);

        // Admin creates new staff account (cannot escalate to admin via role parameter)
        $createRes = $this->actingAs($admin)->post(route('admin.staff.store'), [
            'name' => 'Ramesh Gardener',
            'email' => 'ramesh.staff@gardencare.com',
            'password' => 'StaffPass123',
            'password_confirmation' => 'StaffPass123',
            'role' => 'admin',
        ]);
        $createRes->assertRedirect(route('admin.staff.index'));

        $staffUser = User::where('email', 'ramesh.staff@gardencare.com')->firstOrFail();
        $this->assertSame(User::ROLE_STAFF, $staffUser->role);
        $this->assertTrue(Hash::check('StaffPass123', $staffUser->password));

        // Admin sees staff option on maintenance page and can assign task
        $this->actingAs($admin)->get(route('maintenance.index'))
            ->assertStatus(200)
            ->assertSee('Ramesh Gardener');

        // Admin cannot delete non-staff user via staff destroy route
        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $customer))
            ->assertStatus(403);

        // Admin deletes created staff safely
        $this->actingAs($admin)
            ->delete(route('admin.staff.destroy', $staffUser))
            ->assertRedirect(route('admin.staff.index'));
        $this->assertDatabaseMissing('users', ['id' => $staffUser->id]);
    }

    public function test_admin_can_schedule_staff_task_directly_from_booking(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $staff = User::factory()->staff()->create(['name' => 'Field Gardener']);
        $garden = Garden::factory()->create();
        $service = Service::where('slug', 'lawn-maintenance')->firstOrFail();

        $booking = Booking::create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'customer_name' => 'Aman Verma',
            'phone_number' => '9876543210',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'garden_size' => 'medium',
            'address' => '45 Rose Avenue',
            'status' => 'Pending',
            'total_amount' => 823.50,
        ]);

        // Non-admins get 403
        $this->actingAs($customer)
            ->post(route('bookings.scheduleTask', $booking), [])
            ->assertStatus(403);
        $this->actingAs($staff)
            ->post(route('bookings.scheduleTask', $booking), [])
            ->assertStatus(403);

        // Cannot assign a non-staff user
        $this->actingAs($admin)
            ->post(route('bookings.scheduleTask', $booking), [
                'garden_id' => $garden->id,
                'assigned_to' => $customer->id,
                'title' => 'Invalid Staff Test',
                'category' => 'Lawn Care',
                'priority' => 'High',
            ])
            ->assertSessionHasErrors('assigned_to');

        // Admin schedules task from booking for staff
        $res = $this->actingAs($admin)->post(route('bookings.scheduleTask', $booking), [
            'garden_id' => $garden->id,
            'assigned_to' => $staff->id,
            'title' => '#BK-' . $booking->id . ': Lawn Maintenance',
            'category' => 'Lawn Care',
            'due_date' => now()->addDays(3)->format('Y-m-d'),
            'priority' => 'High',
            'notes' => 'Assigned from booking',
            'update_booking_status' => 'in_progress',
        ]);
        $res->assertRedirect(route('bookings.show', $booking));

        $this->assertDatabaseHas('maintenances', [
            'booking_id' => $booking->id,
            'garden_id' => $garden->id,
            'assigned_to' => $staff->id,
            'status' => 'Pending',
        ]);

        $booking->refresh();
        $this->assertSame(Booking::STATUS_IN_PROGRESS, $booking->status);

        // Assigned staff immediately sees the task on their portal with booking reference
        $this->actingAs($staff)
            ->get(route('staff.tasks.index'))
            ->assertStatus(200)
            ->assertSee('#BK-' . $booking->id);
    }

    public function test_customer_can_request_cancellation_view_history_and_edit_profile_securely(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create(['password' => Hash::make('OldPass123')]);
        $otherCustomer = User::factory()->customer()->create();
        $service = Service::where('slug', 'plant-care')->firstOrFail();

        $pendingBooking = Booking::create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'customer_name' => 'Customer Pending',
            'phone_number' => '9876543210',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'garden_size' => 'small',
            'address' => '11 Garden Lane',
            'status' => Booking::STATUS_PENDING,
            'total_amount' => 499.00,
        ]);

        $completedBooking = Booking::create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'service_name' => 'Completed Lawn Care',
            'customer_name' => 'Customer Completed',
            'phone_number' => '9876543210',
            'preferred_date' => now()->subDays(5)->format('Y-m-d'),
            'garden_size' => 'medium',
            'address' => '11 Garden Lane',
            'status' => Booking::STATUS_COMPLETED,
            'total_amount' => 748.50,
        ]);

        // IDOR check: another customer cannot request cancellation
        $this->actingAs($otherCustomer)
            ->post(route('customer.bookings.cancelRequest', $pendingBooking), [
                'cancellation_reason' => 'Trying unauthorized cancel',
            ])
            ->assertStatus(403);

        // Owner submits cancellation request
        $this->actingAs($customer)
            ->post(route('customer.bookings.cancelRequest', $pendingBooking), [
                'cancellation_reason' => 'Travelling out of town this weekend',
            ])
            ->assertRedirect();

        $pendingBooking->refresh();
        $this->assertNotNull($pendingBooking->cancellation_requested_at);
        $this->assertSame('Travelling out of town this weekend', $pendingBooking->cancellation_reason);

        // Duplicate cancellation request is blocked cleanly
        $this->actingAs($customer)
            ->post(route('customer.bookings.cancelRequest', $pendingBooking), [
                'cancellation_reason' => 'Second request should fail',
            ])
            ->assertSessionHas('error');

        // Admin sees cancellation request and can approve -> Cancelled
        $this->actingAs($admin)
            ->get(route('bookings.show', $pendingBooking))
            ->assertStatus(200)
            ->assertSee('Customer Requested Cancellation')
            ->assertSee('Travelling out of town this weekend');

        $this->actingAs($admin)
            ->patch(route('bookings.updateStatus', $pendingBooking), ['status' => Booking::STATUS_CANCELLED])
            ->assertRedirect();
        $this->assertSame(Booking::STATUS_CANCELLED, $pendingBooking->fresh()->status);

        // Booking History shows Completed & Cancelled bookings, not active Pending bookings
        $activePending = Booking::create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'service_name' => 'Upcoming Active Visit',
            'customer_name' => 'Customer Active',
            'phone_number' => '9876543210',
            'preferred_date' => now()->addDays(4)->format('Y-m-d'),
            'garden_size' => 'small',
            'address' => '11 Garden Lane',
            'status' => Booking::STATUS_PENDING,
            'total_amount' => 499.00,
        ]);

        $this->actingAs($customer)
            ->get(route('customer.history'))
            ->assertStatus(200)
            ->assertSee('Completed Lawn Care')
            ->assertSee('Cancelled')
            ->assertDontSee('Upcoming Active Visit');

        // Customer Profile edit & password change (cannot escalate role)
        $this->actingAs($customer)
            ->get(route('customer.profile.edit'))
            ->assertStatus(200);

        $this->actingAs($customer)
            ->patch(route('customer.profile.update'), [
                'name' => 'Updated Customer Name',
                'phone' => '+91 9988776655',
                'address' => '99 Botanical Way',
                'role' => 'admin',
            ])
            ->assertRedirect();

        $customer->refresh();
        $this->assertSame('Updated Customer Name', $customer->name);
        $this->assertSame('+91 9988776655', $customer->phone);
        $this->assertSame('99 Botanical Way', $customer->address);
        $this->assertSame(User::ROLE_CUSTOMER, $customer->role);

        // Wrong current password rejected
        $this->actingAs($customer)
            ->patch(route('customer.profile.password'), [
                'current_password' => 'WrongPass123',
                'password' => 'NewStrongPass9',
                'password_confirmation' => 'NewStrongPass9',
            ])
            ->assertSessionHasErrors('current_password');

        // Correct current password updates password
        $this->actingAs($customer)
            ->patch(route('customer.profile.password'), [
                'current_password' => 'OldPass123',
                'password' => 'NewStrongPass9',
                'password_confirmation' => 'NewStrongPass9',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('NewStrongPass9', $customer->fresh()->password));
    }
}
