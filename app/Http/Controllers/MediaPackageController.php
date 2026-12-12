<?php

namespace App\Http\Controllers;

use App\Domain\Packages\MediaPackageResolver;
use App\Http\Requests\MediaPackageRequest;
use App\Models\MediaPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MediaPackageController extends Controller
{
    public function __construct(private readonly MediaPackageResolver $resolver) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', Rule::in(array_keys(MediaPackageResolver::availableCategories()))],
        ]);

        $packages = MediaPackage::query()
            ->when(
                $filters['search'] ?? null,
                fn ($query, string $search) => $query->where(function ($matches) use ($search): void {
                    $matches->where('name', 'like', '%'.$search.'%')
                        ->orWhere('code', 'like', '%'.$search.'%');
                })
            )
            ->when(
                $filters['category'] ?? null,
                fn ($query, string $category) => $query->where('package_type', $category)
            )
            ->orderBy('package_type')
            ->orderBy('name')
            ->paginate(10)
            ->through(fn (MediaPackage $record): array => [
                'record' => $record,
                'domain' => $this->resolver->resolve($record),
            ]);

        return view('packages.index', [
            'packages' => $packages,
            'filters' => $filters,
            'categories' => MediaPackageResolver::availableCategories(),
        ]);
    }

    public function create(): View
    {
        return view('packages.create', ['package' => new MediaPackage]);
    }

    public function store(MediaPackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['config_json'] = $this->configurationFrom($data);

        MediaPackage::create($data);

        return redirect()->route('dashboard.packages.index')->with('success', 'Paket foto berhasil ditambahkan.');
    }

    public function edit(MediaPackage $package): View
    {
        return view('packages.edit', compact('package'));
    }

    public function update(MediaPackageRequest $request, MediaPackage $package): RedirectResponse
    {
        $data = $request->validated();
        $data['config_json'] = $this->configurationFrom($data);
        $package->update($data);

        return redirect()->route('dashboard.packages.index')->with('success', 'Paket foto berhasil diperbarui.');
    }

    public function destroy(MediaPackage $package): RedirectResponse
    {
        if ($package->bookings()->exists()) {
            return back()->with('error', 'Paket tidak dapat dihapus karena sudah digunakan pada pemesanan.');
        }

        $package->delete();

        return redirect()->route('dashboard.packages.index')->with('success', 'Paket foto berhasil dihapus.');
    }

    private function configurationFrom(array $data): array
    {
        if ($data['package_type'] === 'wedding') {
            return [
                'second_shooter' => (bool) ($data['second_shooter'] ?? false),
                'include_drone' => (bool) ($data['include_drone'] ?? false),
            ];
        }

        return [
            'sku_count' => (int) $data['sku_count'],
            'studio_lighting' => (bool) ($data['studio_lighting'] ?? false),
        ];
    }
}
