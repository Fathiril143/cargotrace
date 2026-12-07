<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\BarcodeService;
use App\Services\PricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BillingAndLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_existing_shipments_receive_invoice_and_public_token(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $carrier = Carrier::create(['name' => 'Legacy Carrier', 'code' => 'LEG-CAR', 'is_active' => true]);
        $origin = Location::create(['name' => 'Legacy Origin', 'city' => 'Jakarta', 'country' => 'ID']);
        $destination = Location::create(['name' => 'Legacy Destination', 'city' => 'Medan', 'country' => 'ID']);

        $id = DB::table('shipments')->insertGetId([
            'shipment_number' => 'CT-LEGACY-001',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Legacy cargo',
            'expected_arrival_at' => now()->addDay(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        (require database_path('migrations/2026_12_07_000011_backfill_invoice_and_public_tokens.php'))->up();

        $shipment = Shipment::findOrFail($id);
        $this->assertNotNull($shipment->invoice_number);
        $this->assertNotNull($shipment->public_token);
        $this->get(route('public.receipt', $shipment->public_token))->assertOk();
    }

    public function test_pricing_service_calculates_tiers_insurance_and_tax(): void
    {
        $service = app(PricingService::class);

        // REGULAR: 15000 + (5 * 8000) = 55000; no insurance; tax 11% = 6050; total = 61050
        $regular = $service->calculate(5, 'REGULAR', false);
        $this->assertSame(55000.0, $regular['base_rate']);
        $this->assertSame(0.0, $regular['insurance_fee']);
        $this->assertSame(6050.0, $regular['tax_amount']);
        $this->assertSame(61050.0, $regular['total_amount']);

        // EXPRESS with insurance: 35000 + (10 * 16000) = 195000; insurance = max(10000, 9750) = 10000; tax = round(205000 * 0.11) = 22550; total = 227550
        $express = $service->calculate(10, 'EXPRESS', true);
        $this->assertSame(195000.0, $express['base_rate']);
        $this->assertSame(10000.0, $express['insurance_fee']);
        $this->assertSame(22550.0, $express['tax_amount']);
        $this->assertSame(227550.0, $express['total_amount']);

        // CARGO_HEAVY enforces minimum 10 kg: 85000 + (10 * 12000) = 205000
        $heavy = $service->calculate(3, 'CARGO_HEAVY', false);
        $this->assertSame(10.0, $heavy['chargeable_weight']);
        $this->assertSame(205000.0, $heavy['base_rate']);
    }

    public function test_barcode_service_generates_scannable_svg(): void
    {
        $svg = app(BarcodeService::class)->code128Svg('CT-261207-ABC123');
        $this->assertStringContainsString('<svg', $svg);
        $this->assertStringContainsString('<rect', $svg);
        $this->assertStringContainsString('CT-261207-ABC123', $svg);
    }

    public function test_shipment_creation_generates_invoice_pricing_and_receipt(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer', 'name' => 'PT Maju Jaya']);
        $carrier = Carrier::create(['name' => 'CargoTrace Express', 'code' => 'CT-EXP', 'is_active' => true]);
        $origin = Location::create(['name' => 'Jakarta Hub', 'city' => 'Jakarta', 'country' => 'ID', 'latitude' => -6.2, 'longitude' => 106.8]);
        $destination = Location::create(['name' => 'Surabaya Hub', 'city' => 'Surabaya', 'country' => 'ID', 'latitude' => -7.25, 'longitude' => 112.75]);

        $response = $this->actingAs($admin)->post(route('shipments.store'), [
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'sender_name' => 'Budi Santoso',
            'sender_phone' => '08123456789',
            'sender_address' => 'Jl. Sudirman No 1, Jakarta',
            'recipient_name' => 'Siti Aminah',
            'recipient_phone' => '08987654321',
            'recipient_address' => 'Jl. Basuki Rahmat, Surabaya',
            'cargo_type' => 'Industrial Sensors',
            'service_type' => 'EXPRESS',
            'weight_kg' => 5,
            'dimensions_cm' => '40x30x25 cm',
            'include_insurance' => '1',
            'payment_method' => 'QRIS',
            'payment_status' => 'UNPAID',
            'expected_departure_at' => now()->addHour()->toDateTimeString(),
            'expected_arrival_at' => now()->addDays(2)->toDateTimeString(),
        ]);

        $shipment = Shipment::firstOrFail();
        $response->assertRedirect(route('shipments.receipt', $shipment));

        $this->assertNotNull($shipment->invoice_number);
        $this->assertNotNull($shipment->public_token);
        $this->assertSame('EXPRESS', $shipment->service_type);
        $this->assertSame('QRIS', $shipment->payment_method);
        $this->assertSame('UNPAID', $shipment->payment_status);
        $this->assertNull($shipment->paid_at);

        // 35000 + (5 * 16000) = 115000; insurance = 10000; tax = 125000 * 0.11 = 13750; total = 138750
        $this->assertEquals(115000.0, (float) $shipment->base_rate);
        $this->assertEquals(10000.0, (float) $shipment->insurance_fee);
        $this->assertEquals(13750.0, (float) $shipment->tax_amount);
        $this->assertEquals(138750.0, (float) $shipment->total_amount);

        // Receipt page renders cleanly for admin & owning customer
        $this->actingAs($customer)->get(route('shipments.receipt', $shipment))
            ->assertOk()
            ->assertSee($shipment->shipment_number)
            ->assertSee($shipment->invoice_number)
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Aminah')
            ->assertSee('BELUM BAYAR');

        $this->actingAs($customer)->patch(route('shipments.payment.confirm', $shipment))
            ->assertForbidden();
        $this->assertSame('UNPAID', $shipment->fresh()->payment_status);

        // Only operations staff can confirm a payment.
        $this->actingAs($admin)->patch(route('shipments.payment.confirm', $shipment))
            ->assertRedirect();

        $shipment->refresh();
        $this->assertSame('PAID', $shipment->payment_status);
        $this->assertNotNull($shipment->paid_at);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'shipment.payment_confirmed',
            'entity_id' => $shipment->id,
        ]);
    }

    public function test_public_tracking_and_receipt_are_read_only(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $carrier = Carrier::create(['name' => 'Public Carrier', 'code' => 'PUB-CAR', 'is_active' => true]);
        $origin = Location::create(['name' => 'Bandung Hub', 'city' => 'Bandung', 'country' => 'ID', 'latitude' => -6.9, 'longitude' => 107.6]);
        $destination = Location::create(['name' => 'Semarang Hub', 'city' => 'Semarang', 'country' => 'ID', 'latitude' => -7.0, 'longitude' => 110.4]);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-PUB-999111',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'sender_name' => 'Sender Public',
            'recipient_name' => 'Recipient Public',
            'cargo_type' => 'Textiles',
            'service_type' => 'REGULAR',
            'weight_kg' => 2,
            'base_rate' => 31000,
            'insurance_fee' => 0,
            'tax_amount' => 3410,
            'total_amount' => 34410,
            'payment_method' => 'TRANSFER',
            'payment_status' => 'UNPAID',
            'expected_departure_at' => now(),
            'expected_arrival_at' => now()->addDays(2),
            'status' => 'IN_TRANSIT',
        ]);

        // Public tracking lookup
        $this->get(route('public.track', ['q' => 'CT-PUB-999111']))
            ->assertOk()
            ->assertSee('CT-PUB-999111')
            ->assertSee('Bandung')
            ->assertSee('Semarang')
            ->assertSee('shipment-map')
            ->assertDontSee($shipment->public_token);

        // Public receipt access via token
        $this->get(route('public.receipt', $shipment->public_token))
            ->assertOk()
            ->assertSee('CT-PUB-999111')
            ->assertSee('Sender Public')
            ->assertSee('BELUM BAYAR');

        $this->post('/receipt/'.$shipment->public_token.'/pay')->assertNotFound();

        $shipment->refresh();
        $this->assertSame('UNPAID', $shipment->payment_status);
        $this->assertNull($shipment->paid_at);
    }

    public function test_multi_language_switcher_persists_across_four_supported_locales(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        // Default is Indonesian ('id')
        $this->actingAs($customer)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pesanan saya');

        // Switch to English ('en')
        $this->actingAs($customer)->get(route('locale.switch', 'en'))
            ->assertRedirect()
            ->assertCookie('cargotrace_locale', 'en');
        $this->actingAs($customer)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('My Shipments');

        // Switch to Malay ('ms')
        $this->actingAs($customer)->get(route('locale.switch', 'ms'))
            ->assertRedirect()
            ->assertCookie('cargotrace_locale', 'ms');
        $this->actingAs($customer)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Penjejakan Langsung');

        // Switch to Spanish ('es')
        $this->actingAs($customer)->get(route('locale.switch', 'es'))
            ->assertRedirect()
            ->assertCookie('cargotrace_locale', 'es');
        $this->actingAs($customer)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Mis Envíos');

        // Unsupported locale returns 404
        $this->actingAs($customer)->get('/locale/fr')->assertNotFound();
    }
}
