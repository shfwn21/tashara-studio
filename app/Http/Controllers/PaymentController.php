<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /** Pelanggan mengunggah bukti transfer (DP atau pelunasan). */
    public function store(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $banks = collect(config('tashara.banks'))->pluck('name')->all();
        $result = DB::transaction(function () use ($request, $booking, $banks) {
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $type = $lockedBooking->nextPaymentType();

            if ($type === null) {
                return 'Tidak ada pembayaran yang perlu dilakukan untuk booking ini.';
            }

            if ($lockedBooking->pendingPayment()) {
                return 'Bukti pembayaran sebelumnya masih menunggu verifikasi admin.';
            }

            $data = $request->validate([
                'method' => ['required', 'in:' . implode(',', $banks)],
                'sender_name' => ['required', 'string', 'max:100'],
                'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            ]);

            $path = $request->file('proof')->store('proofs', 'local');
            if (! $path) {
                throw ValidationException::withMessages(['proof' => 'Bukti pembayaran gagal disimpan. Silakan coba lagi.']);
            }

            Payment::create([
                'booking_id' => $lockedBooking->id,
                'type' => $type,
                'amount' => $lockedBooking->nextPaymentAmount(),
                'method' => $data['method'],
                'sender_name' => $data['sender_name'],
                'proof_path' => $path,
                'status' => 'menunggu_verifikasi',
            ]);

            return null;
        });

        if ($result !== null) {
            return back()->with('error', $result);
        }

        return back()->with('success', 'Bukti pembayaran terkirim. Admin akan memverifikasi secepatnya.');
    }

    /** Menampilkan bukti transfer hanya untuk pemilik booking atau admin. */
    public function proof(Request $request, Payment $payment)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $payment->booking->user_id === $user->id, 403);
        $storage = Storage::disk('local');
        abort_unless($storage->exists($payment->proof_path), 404);

        return $storage->response($payment->proof_path);
    }
}
