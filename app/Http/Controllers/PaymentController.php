<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Registration;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    // ==========================================
    // MEMBUAT PEMBAYARAN INTERNAL
    // ==========================================

    public function create(Registration $registration)
    {
        $registration->load(['team', 'tournament', 'payment']);

        if (
            !$registration->team ||
            (int) $registration->team->created_by !== (int) auth()->id()
        ) {
            abort(403, 'Kamu tidak memiliki akses ke pendaftaran ini.');
        }

        $tournament = $registration->tournament;

        if (!$tournament) {
            abort(404, 'Turnamen tidak ditemukan.');
        }

        if ($registration->status === 'confirmed') {
            return back()->with(
                'info',
                'Pendaftaran ini sudah dikonfirmasi.'
            );
        }

        if ($tournament->status !== 'Upcoming') {
            return back()->with(
                'error',
                'Pendaftaran turnamen tidak tersedia.'
            );
        }

        if (
            $tournament->registration_end &&
            now()->startOfDay()->gt($tournament->registration_end)
        ) {
            return back()->with(
                'error',
                'Masa pendaftaran turnamen sudah berakhir.'
            );
        }

        if ((float) $tournament->registration_fee <= 0) {
            return back()->with(
                'error',
                'Biaya pendaftaran belum diatur.'
            );
        }

        $payment = $registration->payment;

        if ($payment && $payment->status === 'paid') {
            return back()->with(
                'info',
                'Pembayaran sudah berhasil.'
            );
        }

        // Gunakan pembayaran pending yang masih berlaku
        if (
            $payment &&
            $payment->status === 'pending' &&
            (!$payment->expires_at || $payment->expires_at->isFuture())
        ) {
            return redirect()->route(
                'payments.checkout',
                $payment->id
            );
        }

        // Buat atau perbarui transaksi internal
        $payment = Payment::updateOrCreate(
            ['registration_id' => $registration->id],
            [
                'order_id' => 'ARK-' . strtoupper(Str::random(16)),
                'amount' => $tournament->registration_fee,
                'status' => 'pending',
                'payment_type' => null,
                'transaction_id' => null,
                'snap_token' => null,
                'snap_redirect_url' => null,
                'paid_at' => null,
                'expires_at' => now()->addDay(),
            ]
        );

        return redirect()->route(
            'payments.checkout',
            $payment->id
        );
    }

    // ==========================================
    // HALAMAN CHECKOUT
    // ==========================================

    public function checkout(Payment $payment)
    {
        $payment->load([
            'registration.team',
            'registration.tournament'
        ]);

        $registration = $payment->registration;

        if (
            !$registration ||
            !$registration->team ||
            (int) $registration->team->created_by !== (int) auth()->id()
        ) {
            abort(403, 'Kamu tidak memiliki akses ke pembayaran ini.');
        }

        if ($payment->status === 'paid') {
            return redirect()->route(
                'payments.success',
                $payment->id
            );
        }

        if ($payment->status !== 'pending') {
            return back()->with(
                'error',
                'Transaksi ini tidak dapat dilanjutkan.'
            );
        }

        return view('payments.checkout', compact(
            'payment',
            'registration'
        ));
    }

    // ==========================================
    // PROSES PEMBAYARAN SIMULASI
    // ==========================================

    public function process(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'payment_method' => [
                'required',
                'in:Transfer Bank,E-Wallet,QRIS'
            ],
        ]);

        DB::transaction(function () use ($payment, $validated) {

            $payment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $registration = $payment->registration()
                ->with(['team', 'tournament'])
                ->first();

            if (
                !$registration ||
                !$registration->team ||
                (int) $registration->team->created_by !== (int) auth()->id()
            ) {
                abort(403, 'Kamu tidak memiliki akses ke pembayaran ini.');
            }

            if ($payment->status === 'paid') {
                return;
            }

            if ($payment->status !== 'pending') {
                abort(409, 'Status pembayaran tidak valid.');
            }

            if (
                $payment->expires_at &&
                $payment->expires_at->isPast()
            ) {
                abort(409, 'Waktu pembayaran sudah berakhir.');
            }

            // Pembayaran simulasi internal
            $payment->update([
                'status' => 'paid',
                'payment_type' => $validated['payment_method'],
                'transaction_id' => 'SIM-' . strtoupper(Str::random(12)),
                'paid_at' => now(),
            ]);

            $registration->update([
                'status' => 'confirmed',
            ]);

            // Notifikasi kepada pemilik tim
            UserNotification::create([
                'user_id' => $registration->team->created_by,
                'title' => 'Pembayaran Berhasil!',
                'message' =>
                    'Pembayaran simulasi pendaftaran tim ' .
                    $registration->team->name .
                    ' untuk turnamen ' .
                    ($registration->tournament->name ?? 'ARKTOUR') .
                    ' berhasil dikonfirmasi.',
                'type' => 'success',
                'link' => route(
                    'tournaments.show',
                    $registration->tournament_id
                ),
            ]);
        });

        return redirect()->route(
            'payments.success',
            $payment->id
        )->with('success', 'Pembayaran berhasil!');
    }

    // ==========================================
    // HALAMAN PEMBAYARAN BERHASIL
    // ==========================================

    public function success(Payment $payment)
    {
        $payment->load([
            'registration.team',
            'registration.tournament'
        ]);

        $registration = $payment->registration;

        if (
            !$registration ||
            !$registration->team ||
            (int) $registration->team->created_by !== (int) auth()->id()
        ) {
            abort(403, 'Kamu tidak memiliki akses ke pembayaran ini.');
        }

        if ($payment->status !== 'paid') {
            return redirect()->route(
                'payments.checkout',
                $payment->id
            )->with('error', 'Pembayaran belum berhasil.');
        }

        return view('payments.success', compact(
            'payment',
            'registration'
        ));
    }
}
