<?php

namespace App\Domain\Packages;

use App\Domain\Contracts\WatermarkInterface;
use InvalidArgumentException;

class ProductShootPackage extends MediaPackage implements WatermarkInterface
{
    private int $skuCount;

    private bool $studioLighting;

    public function __construct(
        string $name,
        int $basePrice,
        int $durationHours,
        int $maxRevisions,
        int $skuCount = 1,
        bool $studioLighting = false
    ) {
        parent::__construct($name, $basePrice, $durationHours, $maxRevisions);

        if ($skuCount < 1) {
            throw new InvalidArgumentException('Jumlah SKU minimal satu.');
        }

        $this->skuCount = $skuCount;
        $this->studioLighting = $studioLighting;
    }

    public function calculateTotalPrice(): int
    {
        return $this->basePrice
            + (25_000 * max(0, $this->skuCount - 10))
            + ($this->studioLighting ? 150_000 : 0);
    }

    public function deliverables(): array
    {
        $deliverables = ['Foto katalog bersih', 'Foto dengan variasi angle', 'Video pendek produk untuk promosi'];

        if ($this->studioLighting) {
            $deliverables[] = 'Setup pencahayaan studio';
        }

        return $deliverables;
    }

    public function packageCategory(): string
    {
        return 'product_shoot';
    }

    public function getWatermarkLabel(string $bookingCode): string
    {
        return "CATALOG PREVIEW • {$bookingCode} • {$this->skuCount} SKU";
    }

    public function shouldApplyWatermark(string $bookingStatus): bool
    {
        return $bookingStatus !== 'paid_off';
    }

    public function watermarkLayout(): string
    {
        return 'diagonal_grid';
    }
}
