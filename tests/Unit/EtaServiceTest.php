<?php

namespace Tests\Unit;

use App\Models\Shipment;
use App\Services\EtaService;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EtaServiceTest extends TestCase
{
    public function test_eta_assessment_calculates_delay_and_severity(): void
    {
        config(['cargotrace.delay_threshold_hours' => 12]);
        $shipment = new Shipment([
            'expected_arrival_at' => Carbon::parse('2026-11-10 08:00:00'),
            'estimated_arrival_at' => Carbon::parse('2026-11-11 09:00:00'),
        ]);

        $assessment = app(EtaService::class)->assess($shipment);

        $this->assertTrue($assessment['is_delayed']);
        $this->assertSame(1500, $assessment['delay_minutes']);
        $this->assertSame('HIGH', $assessment['severity']);
        $this->assertTrue($assessment['threshold_breached']);
    }

    public function test_eta_on_or_before_expected_arrival_is_not_delayed(): void
    {
        $shipment = new Shipment([
            'expected_arrival_at' => Carbon::parse('2026-11-10 08:00:00'),
            'estimated_arrival_at' => Carbon::parse('2026-11-10 08:00:00'),
        ]);

        $assessment = app(EtaService::class)->assess($shipment);

        $this->assertFalse($assessment['is_delayed']);
        $this->assertSame(0, $assessment['delay_minutes']);
    }
}
