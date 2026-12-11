<?php

namespace Tests\Unit;

use App\Domain\Packages\ProductShootPackage;
use App\Domain\Packages\WeddingPackage;
use PHPUnit\Framework\TestCase;

class MediaPackageDomainTest extends TestCase
{
    public function test_wedding_package_calculates_price_and_deliverables(): void
    {
        $package = new WeddingPackage('Wedding Lengkap', 3_500_000, 8, 3, true, true);

        $this->assertSame(4_700_000, $package->calculateTotalPrice());
        $this->assertSame(1_410_000, $package->calculateDownPayment());
        $this->assertSame('wedding', $package->packageCategory());
        $this->assertContains('Video highlight pernikahan', $package->deliverables());
        $this->assertContains('Dokumentasi oleh fotografer kedua', $package->deliverables());
        $this->assertContains('Foto dan video udara dengan drone', $package->deliverables());
    }

    public function test_product_package_calculates_sku_and_lighting_surcharges(): void
    {
        $package = new ProductShootPackage('Katalog Produk', 1_200_000, 4, 2, 15, true);

        $this->assertSame(1_475_000, $package->calculateTotalPrice());
        $this->assertSame(442_500, $package->calculateDownPayment());
        $this->assertSame('product_shoot', $package->packageCategory());
        $this->assertContains('Video pendek produk untuk promosi', $package->deliverables());
        $this->assertContains('Setup pencahayaan studio', $package->deliverables());
    }

    public function test_watermark_policies_include_package_specific_labels_and_layouts(): void
    {
        $wedding = new WeddingPackage('Wedding', 1_000_000, 4, 2);
        $product = new ProductShootPackage('Produk', 1_000_000, 2, 1, 12);

        $this->assertSame('PROOF • BK-001 • STUDIO', $wedding->getWatermarkLabel('BK-001'));
        $this->assertSame('corner_signature', $wedding->watermarkLayout());
        $this->assertTrue($wedding->shouldApplyWatermark('preview_ready'));
        $this->assertFalse($wedding->shouldApplyWatermark('paid_off'));

        $this->assertSame('CATALOG PREVIEW • BK-002 • 12 SKU', $product->getWatermarkLabel('BK-002'));
        $this->assertSame('diagonal_grid', $product->watermarkLayout());
        $this->assertTrue($product->shouldApplyWatermark('revision'));
        $this->assertFalse($product->shouldApplyWatermark('paid_off'));
    }
}
