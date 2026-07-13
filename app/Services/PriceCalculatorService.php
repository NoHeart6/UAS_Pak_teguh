<?php

namespace App\Services;

class PriceCalculatorService
{
    public function __construct(private SettingsService $settings) {}

    public function materialPrices(): array
    {
        return [
            'teak'     => (float) $this->settings->get('material.teak.price', 1500000),
            'mahogany' => (float) $this->settings->get('material.mahogany.price', 1000000),
        ];
    }

    public function finishingPrices(): array
    {
        return [
            'natural'  => (float) $this->settings->get('finishing.natural.price', 200000),
            'duco'     => (float) $this->settings->get('finishing.duco.price', 350000),
            'melamine' => (float) $this->settings->get('finishing.melamine.price', 500000),
        ];
    }

    public function laborCosts(): array
    {
        return [
            'cabinet' => (float) $this->settings->get('labor.cabinet.price', 500000),
            'door'    => (float) $this->settings->get('labor.door.price', 300000),
        ];
    }

    /**
     * Get the configurator bounds (for client-side validation).
     */
    public function bounds(): array
    {
        return [
            'min_length'   => (float) $this->settings->get('configurator.min_length', 10),
            'max_length'   => (float) $this->settings->get('configurator.max_length', 300),
            'min_width'    => (float) $this->settings->get('configurator.min_width', 10),
            'max_width'    => (float) $this->settings->get('configurator.max_width', 200),
            'min_thickness' => (float) $this->settings->get('configurator.min_thickness', 1),
            'max_thickness' => (float) $this->settings->get('configurator.max_thickness', 10),
        ];
    }

    public function calculatePrice(
        string $productType,
        float $length,
        float $width,
        string $material,
        string $finishing,
        int $quantity = 1
    ): array {
        $materialPrices  = $this->materialPrices();
        $finishingPrices = $this->finishingPrices();
        $laborCosts      = $this->laborCosts();

        if (!isset($materialPrices[$material])) {
            throw new \InvalidArgumentException("Unknown material: {$material}");
        }
        if (!isset($finishingPrices[$finishing])) {
            throw new \InvalidArgumentException("Unknown finishing: {$finishing}");
        }
        if (!isset($laborCosts[$productType])) {
            throw new \InvalidArgumentException("Unknown product type: {$productType}");
        }

        $areaM2        = ($length * $width) / 10000;
        $materialPrice = $materialPrices[$material];
        $finishingPrice = $finishingPrices[$finishing];
        $laborCost     = $laborCosts[$productType];

        $unitPrice = ($areaM2 * $materialPrice) + $finishingPrice + $laborCost;
        $subtotal  = $unitPrice * $quantity;

        return [
            'unit_price' => round($unitPrice),
            'subtotal'   => round($subtotal),
            'breakdown' => [
                'area_m2'        => round($areaM2, 4),
                'material_cost'  => round($areaM2 * $materialPrice),
                'finishing_cost' => $finishingPrice,
                'labor_cost'     => $laborCost,
            ],
        ];
    }
}
