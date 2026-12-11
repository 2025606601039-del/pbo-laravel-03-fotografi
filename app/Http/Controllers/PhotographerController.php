<?php

namespace App\Http\Controllers;

use App\Http\Requests\PhotographerRequest;
use App\Models\Photographer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PhotographerController extends Controller
{
    public function index(): View
    {
        $photographers = Photographer::query()
            ->orderBy('name')
            ->paginate(12);

        return view('photographers.index', compact('photographers'));
    }

    public function create(): View
    {
        return view('photographers.create', ['photographer' => new Photographer]);
    }

    public function store(PhotographerRequest $request): RedirectResponse
    {
        Photographer::create($request->validated());

        return redirect()->route('dashboard.photographers.index')->with('success', 'Data fotografer berhasil ditambahkan.');
    }

    public function edit(Photographer $photographer): View
    {
        return view('photographers.edit', compact('photographer'));
    }

    public function update(PhotographerRequest $request, Photographer $photographer): RedirectResponse
    {
        $photographer->update($request->validated());

        return redirect()->route('dashboard.photographers.index')->with('success', 'Data fotografer berhasil diperbarui.');
    }

    public function destroy(Photographer $photographer): RedirectResponse
    {
        if ($photographer->bookings()->exists()) {
            return back()->with('error', 'Fotografer tidak dapat dihapus karena sudah memiliki pemesanan.');
        }

        $photographer->delete();

        return redirect()->route('dashboard.photographers.index')->with('success', 'Data fotografer berhasil dihapus.');
    }
}
