<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintResponse;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintManagementTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);
    }

    private function makeStaff(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_STAFF,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/complaints')->assertRedirect('/login');
    }

    public function test_user_can_register_as_staff_and_login_logout(): void
    {
        $this->post('/register', [
            'name' => 'New Agent',
            'email' => 'agent@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'agent@example.com',
            'role' => User::ROLE_STAFF,
        ]);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'agent@example.com',
            'password' => 'Password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_dashboard_displays_metrics_and_charts(): void
    {
        $admin = $this->makeAdmin();
        $customer = Customer::create([
            'customer_name' => 'Alice Tester',
            'email' => 'alice@example.com',
            'phone' => '+91 98765 43210',
            'address' => '123 Main Street',
        ]);
        $category = ComplaintCategory::create([
            'category_name' => 'Billing',
            'description' => 'Billing issues',
        ]);

        Complaint::create([
            'complaint_number' => Complaint::generateComplaintNumber(),
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'subject' => 'Double charge',
            'complaint_type' => 'Billing',
            'description' => 'Charged twice for order.',
            'priority' => 'Urgent',
            'status' => 'Pending',
            'complaint_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Total Customers')
            ->assertSee('Total Complaints')
            ->assertSee('Complaints by Status')
            ->assertSee('Complaints by Category')
            ->assertSee('Monthly Complaint Statistics')
            ->assertSee('Double charge');
    }

    public function test_full_customer_crud_and_rbac(): void
    {
        $admin = $this->makeAdmin();
        $staff = $this->makeStaff();

        $this->actingAs($staff)->post('/customers', [
            'customer_name' => 'Bob Customer',
            'email' => 'bob@example.com',
            'phone' => '+1 415 555 0101',
            'address' => '45 Market St',
        ])->assertRedirect('/customers');

        $customer = Customer::where('email', 'bob@example.com')->firstOrFail();

        $this->actingAs($staff)->get('/customers')->assertOk()->assertSee('Bob Customer');
        $this->actingAs($staff)->get("/customers/{$customer->id}")->assertOk()->assertSee('bob@example.com');
        $this->actingAs($staff)->put("/customers/{$customer->id}", [
            'customer_name' => 'Bob Updated',
            'email' => 'bob@example.com',
            'phone' => '+1 415 555 0101',
            'address' => '99 Market St',
        ])->assertRedirect('/customers');

        // Staff cannot delete
        $this->actingAs($staff)->delete("/customers/{$customer->id}")->assertForbidden();

        // Admin can delete
        $this->actingAs($admin)->delete("/customers/{$customer->id}")->assertRedirect('/customers');
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_category_rbac_and_delete_protection(): void
    {
        $admin = $this->makeAdmin();
        $staff = $this->makeStaff();

        // Staff cannot access category create
        $this->actingAs($staff)->get('/categories/create')->assertForbidden();

        // Admin can create category
        $this->actingAs($admin)->post('/categories', [
            'category_name' => 'Shipping',
            'description' => 'Delivery delays',
        ])->assertRedirect('/categories');

        $category = ComplaintCategory::where('category_name', 'Shipping')->firstOrFail();

        $customer = Customer::create([
            'customer_name' => 'Jane Buyer',
            'email' => 'jane@example.com',
            'phone' => '9876543210',
            'address' => '10 Park Ave',
        ]);

        Complaint::create([
            'complaint_number' => Complaint::generateComplaintNumber(),
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'subject' => 'Late box',
            'complaint_type' => 'Shipping',
            'description' => 'Arrived late.',
            'priority' => 'Medium',
            'status' => 'Pending',
            'complaint_date' => now()->toDateString(),
        ]);

        // Deleting a category with complaints is blocked gracefully
        $this->actingAs($admin)->delete("/categories/{$category->id}")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('complaint_categories', ['id' => $category->id]);
    }

    public function test_full_complaint_lifecycle_filters_and_responses(): void
    {
        $admin = $this->makeAdmin();
        $customer = Customer::create([
            'customer_name' => 'Kiran Patel',
            'email' => 'kiran@example.com',
            'phone' => '+91 90000 12345',
            'address' => '7 Ring Road',
        ]);
        $category = ComplaintCategory::create([
            'category_name' => 'Product Quality',
            'description' => 'Quality issues',
        ]);

        $number = Complaint::generateComplaintNumber();
        $this->assertMatchesRegularExpression('/^CMP-\d{4}-\d{4}$/', $number);

        // Create complaint
        $this->actingAs($admin)->post('/complaints', [
            'complaint_number' => $number,
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'subject' => 'Scratched surface',
            'complaint_type' => '',
            'description' => 'Visible scratch on lid.',
            'priority' => 'High',
            'status' => 'Pending',
            'complaint_date' => now()->toDateString(),
        ])->assertRedirect();

        $complaint = Complaint::where('complaint_number', $number)->firstOrFail();
        $this->assertEquals('Product Quality', $complaint->complaint_type);

        // Search and filter
        $this->actingAs($admin)->get('/complaints?search=Kiran&priority=High&status=Pending')
            ->assertOk()
            ->assertSee($number)
            ->assertSee('Scratched surface');

        // Add response and transition status to Resolved
        $this->actingAs($admin)->post('/responses', [
            'complaint_id' => $complaint->id,
            'response_message' => 'Sending replacement unit today.',
            'responded_by' => 'Admin Agent',
            'new_status' => 'Resolved',
            'redirect_to' => 'complaint',
        ])->assertRedirect("/complaints/{$complaint->id}");

        $complaint->refresh();
        $this->assertEquals('Resolved', $complaint->status);
        $this->assertNotNull($complaint->resolution_date);

        $responseRecord = ComplaintResponse::firstOrFail();
        $this->actingAs($admin)->put("/responses/{$responseRecord->id}", [
            'response_message' => 'Replacement unit delivered and confirmed.',
            'responded_by' => 'Admin Agent',
            'response_date' => now()->format('Y-m-d\TH:i'),
        ])->assertRedirect("/complaints/{$complaint->id}");

        $this->assertDatabaseHas('complaint_responses', [
            'id' => $responseRecord->id,
            'response_message' => 'Replacement unit delivered and confirmed.',
        ]);

        // Admin deletes complaint (responses cascade)
        $this->actingAs($admin)->delete("/complaints/{$complaint->id}")->assertRedirect('/complaints');
        $this->assertDatabaseMissing('complaints', ['id' => $complaint->id]);
        $this->assertDatabaseMissing('complaint_responses', ['id' => $responseRecord->id]);
    }

    public function test_validation_rejects_invalid_inputs(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post('/customers', [
            'customer_name' => '',
            'email' => 'not-an-email',
            'phone' => 'invalid-phone',
            'address' => '',
        ])->assertSessionHasErrors(['customer_name', 'email', 'phone', 'address']);

        $this->actingAs($admin)->post('/complaints', [
            'complaint_number' => '',
            'customer_id' => 9999,
            'category_id' => 9999,
            'subject' => '',
            'description' => '',
            'priority' => 'CriticalInvalid',
            'status' => 'UnknownStatus',
            'complaint_date' => 'not-a-date',
        ])->assertSessionHasErrors([
            'complaint_number',
            'customer_id',
            'category_id',
            'subject',
            'description',
            'priority',
            'status',
            'complaint_date',
        ]);
    }

    public function test_admin_and_staff_have_distinct_dashboards_and_permissions(): void
    {
        $admin = $this->makeAdmin();
        $staff = $this->makeStaff();

        $customer = Customer::create([
            'customer_name' => 'Riya Verma',
            'email' => 'riya@example.com',
            'phone' => '+91 98111 22233',
            'address' => '11 Lake View Rd',
        ]);
        $category = ComplaintCategory::create([
            'category_name' => 'Support',
            'description' => 'Support issues',
        ]);
        $complaint = Complaint::create([
            'complaint_number' => Complaint::generateComplaintNumber(),
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'subject' => 'Urgent login failure',
            'complaint_type' => 'Support',
            'description' => 'Cannot sign in.',
            'priority' => 'Urgent',
            'status' => 'Pending',
            'complaint_date' => now()->toDateString(),
        ]);

        // Admin sees Executive Admin Dashboard + Manage Users + Export CSV
        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('Executive Admin Dashboard')
            ->assertSee('Manage Users')
            ->assertSee('Export CSV');

        // Staff sees Support Workbench + Active Queue (no Manage Users / Export CSV)
        $this->actingAs($staff)->get('/dashboard')
            ->assertOk()
            ->assertSee('Staff Workbench')
            ->assertSee('Active Complaint Queue')
            ->assertSee('Urgent login failure')
            ->assertDontSee('Manage Users')
            ->assertDontSee('Export CSV');

        // Staff is blocked from Admin-only routes
        $this->actingAs($staff)->get('/users')->assertForbidden();
        $this->actingAs($staff)->get('/complaints/export')->assertForbidden();

        // Admin can export CSV
        $exportResponse = $this->actingAs($admin)->get('/complaints/export');
        $exportResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $exportResponse->headers->get('content-type'));

        // Staff cannot reject a complaint
        $this->actingAs($staff)->put("/complaints/{$complaint->id}", [
            'complaint_number' => $complaint->complaint_number,
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'subject' => $complaint->subject,
            'description' => $complaint->description,
            'priority' => 'Urgent',
            'status' => 'Rejected',
            'complaint_date' => $complaint->complaint_date->toDateString(),
        ])->assertSessionHasErrors(['status']);

        // Staff CAN mark a complaint Resolved
        $this->actingAs($staff)->put("/complaints/{$complaint->id}", [
            'complaint_number' => $complaint->complaint_number,
            'customer_id' => $customer->id,
            'category_id' => $category->id,
            'subject' => $complaint->subject,
            'description' => $complaint->description,
            'priority' => 'Urgent',
            'status' => 'Resolved',
            'complaint_date' => $complaint->complaint_date->toDateString(),
        ])->assertRedirect("/complaints/{$complaint->id}");

        $this->assertEquals('Resolved', $complaint->fresh()->status);

        // Admin can manage users, cannot delete or downgrade self
        $this->actingAs($admin)->post('/users', [
            'name' => 'Second Agent',
            'email' => 'second@example.com',
            'role' => User::ROLE_STAFF,
            'password' => '123456',
            'password_confirmation' => '123456',
        ])->assertRedirect('/users');

        $second = User::where('email', 'second@example.com')->firstOrFail();

        $this->actingAs($admin)->delete("/users/{$admin->id}")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($admin)->put("/users/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => User::ROLE_STAFF,
        ])->assertSessionHasErrors(['role']);

        $this->actingAs($admin)->delete("/users/{$second->id}")
            ->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id' => $second->id]);
    }
}
