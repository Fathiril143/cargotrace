<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Services\ShipmentService;
use App\Services\ExceptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use App\Providers\AppServiceProvider;
use Tests\TestCase;

class CargoTraceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_links_use_https_behind_a_proxy(): void
    {
        $this->withServerVariables([
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->get('/login')
            ->assertOk()
            ->assertSee('href="https://127.0.0.1:8000/register"', false);
    }

    public function test_login_links_use_https_when_app_url_is_https(): void
    {
        config()->set('app.url', 'https://cargotrace.example.test');
        (new AppServiceProvider(app()))->boot();

        try {
            $this->get('/login')
                ->assertOk()
                ->assertSee('href="https://127.0.0.1:8000/register"', false);
        } finally {
            URL::forceScheme(null);
        }
    }

    public function test_local_demo_button_signs_in_a_customer(): void
    {
        app()->detectEnvironment(fn () => 'local');

        $this->get('/login')->assertOk()->assertSee('Masuk sebagai Customer Demo');
        $this->withSession(['_token' => 'demo-csrf-token'])
            ->post(route('demo.customer-login'), ['_token' => 'demo-csrf-token'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertSame('customer', auth()->user()->role);
        $this->assertDatabaseHas('users', ['email' => 'demo.customer@cargotrace.test', 'role' => 'customer']);
    }

    public function test_demo_login_is_unavailable_outside_local_environment(): void
    {
        app()->detectEnvironment(fn () => 'production');

        $this->get('/login')->assertOk()->assertDontSee('Masuk sebagai Customer Demo');
        $this->withSession(['_token' => 'demo-csrf-token'])
            ->post(route('demo.customer-login'), ['_token' => 'demo-csrf-token'])
            ->assertNotFound();
    }

    public function test_public_registration_always_creates_a_customer(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Customer',
            'email' => 'new-customer@example.test',
            'password' => 'safe-password-123',
            'password_confirmation' => 'safe-password-123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'new-customer@example.test', 'role' => 'customer']);
    }

    public function test_customer_dashboard_only_summarizes_their_own_orders(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $ownShipment = $this->makeShipment($customer, 'CT-DASH-OWN');
        $otherShipment = $this->makeShipment($other, 'CT-DASH-OTHER');

        $this->actingAs($customer)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pesanan saya')
            ->assertSee($ownShipment->shipment_number)
            ->assertDontSee($otherShipment->shipment_number)
            ->assertDontSee(route('shipments.create'))
            ->assertSee('status-chart');
    }

    public function test_customer_can_only_list_and_open_owned_shipments(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $ownShipment = $this->makeShipment($customer, 'CT-OWN-001');
        $otherShipment = $this->makeShipment($other, 'CT-OTHER-001');

        $this->actingAs($customer)->get(route('shipments.index'))
            ->assertOk()->assertSee($ownShipment->shipment_number)->assertDontSee($otherShipment->shipment_number);
        $this->actingAs($customer)->get(route('shipments.show', $otherShipment))->assertNotFound();
    }

    public function test_only_admin_and_operator_can_create_shipments_for_customers(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);
        $operator = User::factory()->create(['role' => 'operator']);
        $carrier = Carrier::create(['name' => 'Order Carrier', 'code' => 'ORDER-CARRIER', 'is_active' => true]);
        $origin = Location::create(['name' => 'Order Origin', 'latitude' => -6.1, 'longitude' => 106.8]);
        $destination = Location::create(['name' => 'Order Destination', 'latitude' => 1.2, 'longitude' => 103.8]);

        $data = [
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Books',
            'expected_departure_at' => now()->addDay()->toDateTimeString(),
            'expected_arrival_at' => now()->addDays(3)->toDateTimeString(),
        ];

        $this->actingAs($customer)->get(route('shipments.create'))->assertForbidden();
        $this->actingAs($customer)->post(route('shipments.store'), $data)->assertForbidden();
        $this->assertDatabaseCount('shipments', 0);

        $this->actingAs($admin)->get(route('shipments.create'))->assertOk()->assertSee($customer->email);
        $this->actingAs($admin)->post(route('shipments.store'), $data)->assertRedirect();

        $shipment = Shipment::where('customer_id', $customer->id)->firstOrFail();
        $this->assertSame('CREATED', $shipment->status);
        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $shipment->id,
            'event_type' => 'CREATED',
            'location_id' => null,
            'created_by' => $admin->id,
        ]);
        $this->actingAs($customer)->get(route('shipments.show', $shipment))->assertOk();
        $this->actingAs($customer)->patch(route('shipments.transition', $shipment), [
            'status' => 'BOOKED', 'occurred_at' => now()->toDateTimeString(),
        ])->assertForbidden();

        $this->actingAs($operator)->get(route('shipments.create'))->assertOk();
        $this->actingAs($operator)->post(route('shipments.store'), $data)->assertRedirect();
        $this->assertDatabaseCount('shipments', 2);
    }

    public function test_only_administrators_can_manage_accounts(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $this->actingAs($operator)->get(route('admin.users'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New Operator',
            'email' => 'operator@example.test',
            'role' => 'operator',
            'password' => 'safe-password-123',
            'password_confirmation' => 'safe-password-123',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'operator@example.test', 'role' => 'operator']);
    }

    public function test_admin_can_edit_a_user_and_customer_cannot(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get(route('admin.users.edit', $customer))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.users.edit', $customer))->assertOk();
        $this->actingAs($admin)->patch(route('admin.users.update', $customer), [
            'name' => 'Customer Baru',
            'email' => 'customer-baru@example.test',
            'role' => 'operator',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])->assertRedirect(route('admin.users'));

        $customer->refresh();
        $this->assertSame('operator', $customer->role);
        $this->assertSame('Customer Baru', $customer->name);
        $this->assertTrue(Hash::check('password-baru-123', $customer->password));
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.updated', 'entity_id' => $customer->id]);
    }

    public function test_status_transition_records_an_immutable_tracking_event(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $customer = User::factory()->create(['role' => 'customer']);
        $shipment = $this->makeShipment($customer, 'CT-TRANSITION-001');

        app(ShipmentService::class)->transition($shipment, 'BOOKED', $operator, [
            'occurred_at' => now()->toDateTimeString(), 'description' => 'Carrier accepted booking.',
        ]);

        $this->assertDatabaseHas('shipments', ['id' => $shipment->id, 'status' => 'BOOKED']);
        $this->assertDatabaseHas('tracking_events', ['shipment_id' => $shipment->id, 'event_type' => 'BOOKED', 'created_by' => $operator->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'shipment.status_changed', 'entity_id' => $shipment->id]);
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $shipment = $this->makeShipment(User::factory()->create(['role' => 'customer']), 'CT-INVALID-001');

        try {
            app(ShipmentService::class)->transition($shipment, 'IN_TRANSIT', $operator);
            $this->fail('Invalid status transitions must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('status', $exception->errors());
        }
    }

    public function test_tracking_history_rejects_events_earlier_than_the_latest_event(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $shipment = $this->makeShipment(User::factory()->create(['role' => 'customer']), 'CT-TIME-001');
        $shipment->events()->create(['event_type' => 'BOOKED', 'occurred_at' => now(), 'created_by' => $operator->id]);

        try {
            app(ShipmentService::class)->recordEvent($shipment, $operator, [
                'event_type' => 'PORT_ARRIVAL', 'occurred_at' => now()->subHour()->toDateTimeString(),
            ]);
            $this->fail('A backdated tracking event must be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('occurred_at', $exception->errors());
        }
    }

    public function test_exception_can_be_resolved_and_audited(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $shipment = $this->makeShipment(User::factory()->create(['role' => 'customer']), 'CT-EXCEPTION-001');
        $exception = app(ExceptionService::class)->open($shipment, $operator, [
            'type' => 'CUSTOMS_HOLD', 'severity' => 'MEDIUM', 'description' => 'Documents are under review.',
        ]);

        app(ExceptionService::class)->update($exception, $operator, 'RESOLVED');

        $this->assertDatabaseHas('shipment_exceptions', ['id' => $exception->id, 'status' => 'RESOLVED']);
        $this->assertDatabaseHas('audit_logs', ['entity_type' => ShipmentException::class, 'entity_id' => $exception->id, 'action' => 'shipment_exception.status_changed']);
    }

    public function test_customer_api_token_cannot_read_another_customers_shipment(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $shipment = $this->makeShipment($other, 'CT-API-PRIVATE-001');
        $token = $customer->createToken('feature-test')->plainTextToken;

        $this->withToken($token)->getJson('/api/shipments/'.$shipment->id)->assertNotFound();
    }

    public function test_sanctum_api_login_issues_a_bearer_token(): void
    {
        $user = User::factory()->create(['email' => 'api-customer@example.test', 'password' => 'safe-password-123', 'role' => 'customer']);
        $response = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'safe-password-123']);

        $response->assertOk()->assertJsonPath('data.user.role', 'customer')->assertJsonStructure(['data' => ['token', 'token_type']]);
    }

    private function makeShipment(User $customer, string $number): Shipment
    {
        $carrier = Carrier::create(['name' => 'Test Carrier', 'code' => 'T-'.substr(md5($number), 0, 10), 'is_active' => true]);
        $origin = Location::create(['name' => 'Origin '.substr($number, -3), 'city' => 'Jakarta', 'country' => 'ID', 'latitude' => -6.1, 'longitude' => 106.8]);
        $destination = Location::create(['name' => 'Destination '.substr($number, -3), 'city' => 'Singapore', 'country' => 'SG', 'latitude' => 1.2, 'longitude' => 103.8]);

        return Shipment::create([
            'shipment_number' => $number,
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'General cargo',
            'expected_departure_at' => now(),
            'expected_arrival_at' => now()->addDays(3),
            'status' => 'CREATED',
        ]);
    }
}
