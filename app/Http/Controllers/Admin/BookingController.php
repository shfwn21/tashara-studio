<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        Booking::expireOverdue();

        $filters = $request->validate([
            'status' => ['nullable', 'in:menunggu_dp,terkonfirmasi,lunas,selesai,dibatalkan'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $bookings = Booking::with(['user', 'package', 'photographer', 'videographer'])
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['q'] ?? null, function ($query, $term) {
                $query->where(function ($query) use ($term) {
                    $query->where('code', 'like', '%' . $term . '%')
                        ->orWhereHas('user', function ($userQuery) use ($term) {
                            $userQuery->where('name', 'like', '%' . $term . '%')
                                ->orWhere('email', 'like', '%' . $term . '%')
                                ->orWhere('phone', 'like', '%' . $term . '%');
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'package', 'photographer', 'videographer', 'payments']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function verify(Payment $payment)
    {
        $booking = $payment->booking;

        if (in_array($booking->status, ['dibatalkan', 'selesai'], true)) {
            return back()->with('error', 'Booking sudah ' . $booking->statusLabel() . ', pembayaran tidak bisa diverifikasi.');
        }

        if ($payment->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        DB::transaction(function () use ($payment, $booking) {
            $payment->update([
                'status' => 'terverifikasi',
                'paid_at' => now(),
                'admin_note' => null,
            ]);

            if ($payment->type === 'dp' && $booking->status === 'menunggu_dp') {
                $booking->update(['status' => 'terkonfirmasi']);
            }

            // Jika total yang terverifikasi sudah mencapai harga paket -> lunas
            if ($booking->fresh()->paidAmount() >= $booking->total_price) {
                $booking->update(['status' => 'lunas']);
            }
        });

        return back()->with('success', 'Pembayaran ' . $payment->typeLabel() . ' diverifikasi.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $data = $request->validate(['admin_note' => ['required', 'string', 'max:255']]);

        if ($payment->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $payment->update(['status' => 'ditolak', 'admin_note' => $data['admin_note']]);

        return back()->with('success', 'Pembayaran ditolak. Pelanggan dapat mengunggah bukti baru.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate(['status' => ['required', 'in:selesai,dibatalkan']]);

        if ($data['status'] === 'selesai' && $booking->status !== 'lunas') {
            return back()->with('error', 'Booking hanya bisa diselesaikan setelah lunas.');
        }

        if ($booking->status === 'selesai') {
            return back()->with('error', 'Booking sudah selesai.');
        }

        $booking->update(['status' => $data['status']]);

        return back()->with('success', 'Status booking diperbarui.');
    }
}
