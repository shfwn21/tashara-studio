<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        return view('admin.packages.index', ['packages' => Package::orderBy('price')->get()]);
    }

    public function create()
    {
        return view('admin.packages.form', ['package' => new Package(['is_active' => true, 'duration_hours' => 2])]);
    }

    public function store(Request $request)
    {
        Package::create($this->validated($request));

        return redirect()->route('admin.packages.index')->with('success', 'Paket ditambahkan.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.form', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $package->update($this->validated($request));

        return redirect()->route('admin.packages.index')->with('success', 'Paket diperbarui.');
    }

    public function destroy(Package $package)
    {
        if ($package->bookings()->exists()) {
            return back()->with('error', 'Paket ini sudah punya booking. Nonaktifkan saja (edit, hilangkan centang Aktif).');
        }

        $package->delete();

        return back()->with('success', 'Paket dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:foto,video,foto_video'],
            'description' => ['nullable', 'string', 'max:1000'],
            'features' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:24'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
