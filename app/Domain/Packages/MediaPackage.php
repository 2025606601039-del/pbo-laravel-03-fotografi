<?php

namespace App\Domain\Packages;

use App\Traits\FormatsRupiah;
use InvalidArgumentException;

abstract class MediaPackage
{
    use FormatsRupiah;

    protected string $name;

    protected int $basePrice;

    protected int $durationHours;

    protected int $maxRevisions;

    public function __construct(
        string $name,
        int $basePrice,
        int $durationHours,
        int $maxRevisions
    ) {
        if ($basePrice <= 0) {
            throw new InvalidArgumentException('Harga dasar harus lebih besar dari nol.');
        }

        if ($durationHours <= 0) {
            throw new InvalidArgumentException('Durasi paket harus lebih besar dari nol.');
        }

        if ($maxRevisions < 0) {
            throw new InvalidArgumentException('Jumlah revisi tidak boleh negatif.');
        }

        $this->name = $name;
        $this->basePrice = $basePrice;
        $this->durationHours = $durationHours;
        $this->maxRevisions = $maxRevisions;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBasePrice(): int
    {
        return $this->basePrice;
    }

    public function setBasePrice(int $price): void
    {
        if ($price <= 0) {
            throw new InvalidArgumentException('Harga dasar harus lebih besar dari nol.');
        }

        $this->basePrice = $price;
    }

    public function getDurationHours(): int
    {
        return $this->durationHours;
    }

    public function getMaxRevisions(): int
    {
        return $this->maxRevisions;
    }

    public function setMaxRevisions(int $max): void
    {
        if ($max < 0) {
            throw new InvalidArgumentException('Jumlah revisi tidak boleh negatif.');
        }

        $this->maxRevisions = $max;
    }

    abstract public function calculateTotalPrice(): int;

    abstract public function deliverables(): array;

    abstract public function packageCategory(): string;

    final public function calculateDownPayment(float $ratio = 0.3): int
    {
        if (! is_finite($ratio) || $ratio < 0.1 || $ratio > 0.9) {
            throw new InvalidArgumentException('Rasio uang muka harus antara 0.1 sampai 0.9.');
        }

        return (int) round($this->calculateTotalPrice() * $ratio, 0, PHP_ROUND_HALF_UP);
    }

    public function remainingRevisions(int $usedRevisions): int
    {
        return max(0, $this->maxRevisions - $usedRevisions);
    }

    public function __destruct()
    {
        if (function_exists('app') && app()->bound('log')) {
            app('log')->debug('Objek paket media dilepas.', ['name' => $this->name]);
        }
    }
}
