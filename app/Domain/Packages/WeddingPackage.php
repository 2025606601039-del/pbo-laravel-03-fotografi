<?php

namespace App\Domain\Packages;

use App\Domain\Contracts\WatermarkInterface;

class WeddingPackage extends MediaPackage implements WatermarkInterface
{
    private bool $secondShooter;

    private bool $includeDrone;

    public function __construct(
        string $name,
        int $basePrice,
        int $durationHours,
        int $maxRevisions,
        bool $secondShooter = false,
        bool $includeDrone = false
    ) {
        parent::__construct($name, $basePrice, $durationHours, $maxRevisions);

        $this->secondShooter = $secondShooter;
        $this->includeDrone = $includeDrone;
    }

    public function calculateTotalPrice(): int
    {
        return $this->basePrice
            + ($this->secondShooter ? 700_000 : 0)
            + ($this->includeDrone ? 500_000 : 0);
    }

    public function deliverables(): array
    {
        $deliverables = ['Album cetak', 'Galeri online', 'Video highlight pernikahan'];

        if ($this->secondShooter) {
            $deliverables[] = 'Dokumentasi oleh fotografer kedua';
        }

        if ($this->includeDrone) {
            $deliverables[] = 'Foto dan video udara dengan drone';
        }

        return $deliverables;
    }

    public function packageCategory(): string
    {
        return 'wedding';
    }

    public function getWatermarkLabel(string $bookingCode): string
    {
        return "PROOF • {$bookingCode} • STUDIO";
    }

    public function shouldApplyWatermark(string $bookingStatus): bool
    {
        return $bookingStatus !== 'paid_off';
    }

    public function watermarkLayout(): string
    {
        return 'corner_signature';
    }
}
