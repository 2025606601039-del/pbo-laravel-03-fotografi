<?php

namespace App\Domain\Packages;

use App\Models\MediaPackage as MediaPackageModel;
use InvalidArgumentException;

final class MediaPackageResolver
{
    public static function availableCategories(): array
    {
        return [
            'wedding' => 'Pernikahan',
            'product_shoot' => 'Foto Produk',
        ];
    }

    public function resolve(MediaPackageModel $record): MediaPackage
    {
        $config = $record->config_json ?? [];

        return match ($record->package_type) {
            'wedding' => new WeddingPackage(
                $record->name,
                $record->base_price,
                $record->duration_hours,
                $record->max_revisions,
                (bool) ($config['second_shooter'] ?? $config['second_photographer'] ?? false),
                (bool) ($config['include_drone'] ?? false),
            ),
            'product_shoot' => new ProductShootPackage(
                $record->name,
                $record->base_price,
                $record->duration_hours,
                $record->max_revisions,
                (int) ($config['sku_count'] ?? 1),
                (bool) ($config['studio_lighting'] ?? false),
            ),
            default => throw new InvalidArgumentException(
                "Tipe paket media tidak dikenal: {$record->package_type}"
            ),
        };
    }
}
