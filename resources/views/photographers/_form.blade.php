<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label for="name" class="form-label">Nama</label>
            <input id="name" name="name" value="{{ old('name', $photographer->name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="specialty" class="form-label">Spesialisasi</label>
            <select id="specialty" name="specialty" class="form-select" required>
                @php($specialties = ['wedding' => 'Pernikahan & video highlight', 'produk' => 'Foto produk & video pendek', 'video' => 'Videografi'])
                @if ($photographer->specialty && !array_key_exists($photographer->specialty, $specialties))
                    <option value="{{ $photographer->specialty }}" @selected(old('specialty', $photographer->specialty) === $photographer->specialty)>{{ $photographer->specialty }}</option>
                @endif
                @foreach ($specialties as $value => $label)
                    <option value="{{ $value }}" @selected(old('specialty', $photographer->specialty ?: 'wedding') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label">Telepon</label>
            <input id="phone" name="phone" value="{{ old('phone', $photographer->phone) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $photographer->email) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select" required>
                <option value="available" @selected(old('status', $photographer->status ?: 'available') === 'available')>Tersedia</option>
                <option value="busy" @selected(old('status', $photographer->status) === 'busy')>Sibuk</option>
            </select>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('dashboard.photographers.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
