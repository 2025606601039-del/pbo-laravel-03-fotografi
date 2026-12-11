@php
    $config = $package->config_json ?? [];
    $selectedType = old('package_type', $package->package_type ?? 'wedding');
    $secondShooter = old('second_shooter', $config['second_shooter'] ?? $config['second_photographer'] ?? false);
    $includeDrone = old('include_drone', $config['include_drone'] ?? false);
    $skuCount = old('sku_count', $config['sku_count'] ?? 1);
    $studioLighting = old('studio_lighting', $config['studio_lighting'] ?? false);
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div class="row g-3">
        <div class="col-md-4">
            <label for="code" class="form-label">Kode paket</label>
            <input id="code" name="code" value="{{ old('code', $package->code) }}" class="form-control @error('code') is-invalid @enderror" required>
            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-8">
            <label for="name" class="form-label">Nama paket</label>
            <input id="name" name="name" value="{{ old('name', $package->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label for="package_type" class="form-label">Kategori</label>
            <select id="package_type" name="package_type" class="form-select" required>
                <option value="wedding" @selected($selectedType === 'wedding')>Pernikahan</option>
                <option value="product_shoot" @selected($selectedType === 'product_shoot')>Foto produk</option>
            </select>
        </div>
        <div class="col-md-4">
            <label for="base_price" class="form-label">Harga dasar (Rp)</label>
            <input id="base_price" name="base_price" type="number" min="1" value="{{ old('base_price', $package->base_price) }}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label for="duration_hours" class="form-label">Durasi (jam)</label>
            <input id="duration_hours" name="duration_hours" type="number" min="1" value="{{ old('duration_hours', $package->duration_hours) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="max_revisions" class="form-label">Batas revisi</label>
            <input id="max_revisions" name="max_revisions" type="number" min="0" value="{{ old('max_revisions', $package->max_revisions) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="edited_photo_count" class="form-label">Jumlah foto edit</label>
            <input id="edited_photo_count" name="edited_photo_count" type="number" min="0" value="{{ old('edited_photo_count', $package->edited_photo_count) }}" class="form-control" required>
        </div>
    </div>

    <fieldset id="wedding-options" class="border rounded p-3 mt-4">
        <legend class="float-none w-auto px-2 fs-6">Opsi pernikahan</legend>
        <div class="form-check">
            <input id="second_shooter" name="second_shooter" value="1" type="checkbox" class="form-check-input" @checked($secondShooter)>
            <label for="second_shooter" class="form-check-label">Fotografer kedua (+Rp 1.500.000)</label>
        </div>
        <div class="form-check mt-2">
            <input id="include_drone" name="include_drone" value="1" type="checkbox" class="form-check-input" @checked($includeDrone)>
            <label for="include_drone" class="form-check-label">Dokumentasi drone (+Rp 1.000.000)</label>
        </div>
    </fieldset>

    <fieldset id="product-options" class="border rounded p-3 mt-4">
        <legend class="float-none w-auto px-2 fs-6">Opsi foto produk</legend>
        <div class="mb-3">
            <label for="sku_count" class="form-label">Jumlah SKU</label>
            <input id="sku_count" name="sku_count" type="number" min="1" value="{{ $skuCount }}" class="form-control">
            <div class="form-text">Biaya tambahan Rp 75.000 per SKU setelah 10 SKU.</div>
        </div>
        <div class="form-check">
            <input id="studio_lighting" name="studio_lighting" value="1" type="checkbox" class="form-check-input" @checked($studioLighting)>
            <label for="studio_lighting" class="form-check-label">Setup pencahayaan studio (+Rp 400.000)</label>
        </div>
    </fieldset>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('dashboard.packages.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

@push('scripts')
    <script>
        const packageType = document.getElementById('package_type');
        const weddingOptions = document.getElementById('wedding-options');
        const productOptions = document.getElementById('product-options');
        const skuCount = document.getElementById('sku_count');

        function togglePackageOptions() {
            const isWedding = packageType.value === 'wedding';
            weddingOptions.hidden = !isWedding;
            productOptions.hidden = isWedding;
            skuCount.required = !isWedding;
        }

        packageType.addEventListener('change', togglePackageOptions);
        togglePackageOptions();
    </script>
@endpush
