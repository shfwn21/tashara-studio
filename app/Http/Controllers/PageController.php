<?php

namespace App\Http\Controllers;

use App\Models\Crew;
use App\Models\Package;
use App\Models\Portofolio;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'packages' => Package::where('is_active', true)->orderBy('price')->get(),
            'portofolios' => Portofolio::latest()->take(6)->get(),
            'crews' => Crew::where('is_active', true)->orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function portofolio(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:50'],
        ]);

        $query = Portofolio::query()->latest();
        $query->when($filters['q'] ?? null, function ($query, $term) {
            $query->where(function ($query) use ($term) {
                $query->where('title', 'like', '%' . $term . '%')
                    ->orWhere('category', 'like', '%' . $term . '%')
                    ->orWhere('description', 'like', '%' . $term . '%');
            });
        });
        $query->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category));

        return view('portofolio', [
            'portofolios' => $query->paginate(12)->withQueryString(),
            'categories' => Portofolio::query()->select('category')->distinct()->orderBy('category')->pluck('category'),
        ]);
    }
}
