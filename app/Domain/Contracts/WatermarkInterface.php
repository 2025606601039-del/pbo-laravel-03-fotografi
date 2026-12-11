<?php

namespace App\Domain\Contracts;

interface WatermarkInterface
{
    public function getWatermarkLabel(string $bookingCode): string;

    public function shouldApplyWatermark(string $bookingStatus): bool;

    public function watermarkLayout(): string;
}
