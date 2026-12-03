<?php

namespace App\Http\Controllers;

use App\Mail\ReservationRequestReceived;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class ReservationController extends Controller
{
    /**
     * Store a reservation request and notify the rental team.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'vehicle_type' => ['required', Rule::exists('categories', 'name')],
            'pickup_location' => ['required', 'string', 'max:180'],
            'return_location' => ['required', 'string', 'max:180'],
            'pickup_at' => ['required', 'date'],
            'return_at' => ['required', 'date', 'after:pickup_at'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $ownerEmail = config('services.reservation.owner_email');

        if (blank($ownerEmail)) {
            throw new RuntimeException('Set RESERVATION_OWNER_EMAIL before accepting reservation requests.');
        }

        $reservation = DB::transaction(fn (): Reservation => Reservation::create($validated));

        try {
            Mail::to($ownerEmail)->send(new ReservationRequestReceived($reservation));
        } catch (Throwable $exception) {
            Log::error('Failed to email a car rental reservation request.', [
                'reservation_id' => $reservation->id,
                'recipient' => $ownerEmail,
                'exception' => $exception,
            ]);

            return redirect()->to(route('home').'#reservation')
                ->with('warning', 'Your request was saved, but we could not email our team. Please call us to confirm they received it.');
        }

        return redirect()->to(route('home').'#reservation')
            ->with('success', 'Thanks! Your reservation request has been sent. Our team will contact you to discuss availability.');
    }
}
