<?php

namespace App\Services;

class PricingService
{
    public const TAX_RATE = 0.11;

    public const INSURANCE_RATE = 0.05;

    public const INSURANCE_MIN = 10000;

    public const TIERS = [
        'REGULAR' => [
            'base_fee' => 15000,
            'per_kg' => 8000,
            'min_weight_kg' => 1,
        ],
        'EXPRESS' => [
            'base_fee' => 35000,
            'per_kg' => 16000,
            'min_weight_kg' => 1,
        ],
        'CARGO_HEAVY' => [
            'base_fee' => 85000,
            'per_kg' => 12000,
            'min_weight_kg' => 10,
        ],
    ];

    /**
     * Calculate itemized shipping costs in IDR.
     *
     * @return array{base_rate: float, insurance_fee: float, tax_amount: float, total_amount: float, chargeable_weight: float}
     */
    public function calculate(float $weightKg, string $serviceType = 'REGULAR', bool $includeInsurance = false): array
    {
        $tier = self::TIERS[$serviceType] ?? self::TIERS['REGULAR'];
        $chargeableWeight = max((float) $tier['min_weight_kg'], max(0.0, $weightKg));

        $baseRate = round($tier['base_fee'] + ($chargeableWeight * $tier['per_kg']), 2);
        $insuranceFee = $includeInsurance
            ? round(max(self::INSURANCE_MIN, $baseRate * self::INSURANCE_RATE), 2)
            : 0.0;
        $taxAmount = round(($baseRate + $insuranceFee) * self::TAX_RATE, 2);
        $totalAmount = round($baseRate + $insuranceFee + $taxAmount, 2);

        return [
            'chargeable_weight' => $chargeableWeight,
            'base_rate' => $baseRate,
            'insurance_fee' => $insuranceFee,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
        ];
    }

    /**
     * Return tariff parameters for real-time client calculation.
     */
    public function tariffConfig(): array
    {
        return [
            'tiers' => self::TIERS,
            'tax_rate' => self::TAX_RATE,
            'insurance_rate' => self::INSURANCE_RATE,
            'insurance_min' => self::INSURANCE_MIN,
        ];
    }
}
