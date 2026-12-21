<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Crew;
use Illuminate\Http\Request;

class CrewController extends Controller
{
    public function index()
    {
        return view('admin.crews.index', ['crews' => Crew::orderBy('role')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.crews.form', ['crew' => new Crew(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        Crew::create($this->validated($request));

        return redirect()->route('admin.crews.index')->with('success', 'Crew ditambahkan.');
    }

    public function edit(Crew $crew)
    {
        return view('admin.crews.form', compact('crew'));
    }

    public function update(Request $request, Crew $crew)
    {
        $crew->update($this->validated($request));

        return redirect()->route('admin.crews.index')->with('success', 'Crew diperbarui.');
    }

    public function destroy(Crew $crew)
    {
        if ($crew->hasBookings()) {
            return back()->with('error', 'Crew ini punya riwayat booking. Nonaktifkan saja (edit, hilangkan centang Aktif).');
        }

        $crew->delete();

        return back()->with('success', 'Crew dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:fotografer,videografer'],
            'specialty' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'instagram' => ['nullable', 'string', 'max:255'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
