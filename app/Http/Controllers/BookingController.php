<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Crew;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        return view('booking.create', [
            'packages' => Package::where('is_active', true)->orderBy('price')->get(),
            'photographers' => Crew::where('is_active', true)->where('role', 'fotografer')->orderBy('name')->get(),
            'videographers' => Crew::where('is_active', true)->where('role', 'videografer')->orderBy('name')->get(),
            'selectedPackage' => $request->integer('paket'),
        ]);
    }

    /** JSON: id crew yang sudah terpakai pada tanggal tertentu. */
    public function availability(Request $request)
    {
        $request->validate(['date' => ['required', 'date']]);

        $busy = Booking::active()
            ->whereDate('event_date', $request->date)
            ->get(['photographer_id', 'videographer_id'])
            ->flatMap(fn ($b) => [$b->photographer_id, $b->videographer_id])
            ->filter()
            ->unique()
            ->values();

        return response()->json(['busy' => $busy]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_id' => ['required', 'exists:packages,id'],
            'event_date' => ['required', 'date', 'after:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'photographer_id' => ['nullable', 'exists:crews,id'],
            'videographer_id' => ['nullable', 'exists:crews,id'],
        ]);

        $package = Package::where('is_active', true)->find($request->package_id);
        if (! $package) {
            throw ValidationException::withMessages(['package_id' => 'Paket tidak tersedia.']);
        }

        $photographerId = null;
        $videographerId = null;
        $errors = [];

        if ($package->needsPhotographer()) {
            $crew = Crew::where('is_active', true)->where('role', 'fotografer')->find($request->photographer_id);
            if (! $crew) {
                $errors['photographer_id'] = 'Pilih fotografer.';
            } else {
                $photographerId = $crew->id;
            }
        }

        if ($package->needsVideographer()) {
            $crew = Crew::where('is_active', true)->where('role', 'videografer')->find($request->videographer_id);
            if (! $crew) {
                $errors['videographer_id'] = 'Pilih videografer.';
            } else {
                $videographerId = $crew->id;
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $booking = DB::transaction(function () use ($request, $package, $photographerId, $videographerId) {
            $crewIds = array_values(array_unique(array_filter([$photographerId, $videographerId])));
            $lockedCrews = Crew::query()
                ->whereIn('id', $crewIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ([
                'photographer_id' => [$photographerId, 'fotografer'],
                'videographer_id' => [$videographerId, 'videografer'],
            ] as $field => [$crewId, $role]) {
                if ($crewId === null) {
                    continue;
                }

                $crew = $lockedCrews->get($crewId);
                if (! $crew || ! $crew->is_active || $crew->role !== $role) {
                    throw ValidationException::withMessages([$field => 'Crew tidak tersedia. Silakan pilih crew lain.']);
                }

                $clash = Booking::active()
                    ->whereDate('event_date', $request->event_date)
                    ->where(fn ($query) => $query->where('photographer_id', $crewId)->orWhere('videographer_id', $crewId))
                    ->exists();

                if ($clash) {
                    throw ValidationException::withMessages([
                        $field => "{$crew->name} sudah terjadwal pada tanggal tersebut. Pilih tanggal atau crew lain.",
                    ]);
                }
            }

            return Booking::create([
                'code' => Booking::generateCode(),
                'user_id' => $request->user()->id,
                'package_id' => $package->id,
                'photographer_id' => $photographerId,
                'videographer_id' => $videographerId,
                'event_date' => $request->event_date,
                'start_time' => $request->start_time,
                'location' => $request->location,
                'notes' => $request->notes,
                'total_price' => $package->price,
                'dp_amount' => $package->dpAmount(),
                'status' => 'menunggu_dp',
                'dp_due_at' => now()->addHours((int) config('tashara.dp_hours')),
            ]);
        });

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Booking dibuat. Silakan bayar DP agar jadwal terkunci.');
    }

    public function index(Request $request)
    {
        Booking::expireOverdue();

        $bookings = $request->user()->bookings()
            ->with(['package', 'photographer', 'videographer'])
            ->latest()
            ->get();

        return view('booking.index', compact('bookings'));
    }

    public function show(Request $request, Booking $booking)
    {
        $this->authorizeOwner($request, $booking);
        Booking::expireOverdue();
        $booking->refresh()->load(['package', 'photographer', 'videographer', 'payments']);

        return view('booking.show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        $this->authorizeOwner($request, $booking);

        if (! $booking->canBeCancelledByCustomer()) {
            return back()->with('error', 'Booking ini tidak bisa dibatalkan sendiri. Hubungi kami via WhatsApp.');
        }

        $booking->update(['status' => 'dibatalkan']);

        return redirect()->route('booking.index')->with('success', 'Booking dibatalkan.');
    }

    private function authorizeOwner(Request $request, Booking $booking): void
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
    }
}
