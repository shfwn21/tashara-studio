<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portofolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    public function index()
    {
        return view('admin.portofolios.index', ['portofolios' => Portofolio::latest()->get()]);
    }

    public function create()
    {
        return view('admin.portofolios.form', ['portofolio' => new Portofolio()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('portofolio', 'public');
        }

        Portofolio::create($data);

        return redirect()->route('admin.portofolios.index')->with('success', 'Portofolio ditambahkan.');
    }

    public function edit(Portofolio $portofolio)
    {
        return view('admin.portofolios.form', compact('portofolio'));
    }

    public function update(Request $request, Portofolio $portofolio)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($portofolio->image_path) {
                Storage::disk('public')->delete($portofolio->image_path);
            }
            $data['image_path'] = $request->file('image')->store('portofolio', 'public');
        }

        $portofolio->update($data);

        return redirect()->route('admin.portofolios.index')->with('success', 'Portofolio diperbarui.');
    }

    public function destroy(Portofolio $portofolio)
    {
        if ($portofolio->image_path) {
            Storage::disk('public')->delete($portofolio->image_path);
        }

        $portofolio->delete();

        return back()->with('success', 'Portofolio dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
