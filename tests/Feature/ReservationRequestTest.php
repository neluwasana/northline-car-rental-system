<?php

namespace Tests\Feature;

use App\Mail\ReservationRequestReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class ReservationRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_valid_reservation_request_is_saved_and_emailed_to_the_owner(): void
    {
        Mail::fake();
        config(['services.reservation.owner_email' => 'reservations@example.com']);

        $response = $this->post(route('reservation-requests.store'), [
            'customer_name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'phone' => '+1 415 555 0134',
            'vehicle_type' => 'SUVs',
            'pickup_location' => 'San Francisco Airport',
            'return_location' => 'Downtown San Francisco',
            'pickup_at' => '2026-12-10T10:00',
            'return_at' => '2026-12-12T10:00',
            'message' => 'Flight arrives at 9:15.',
        ]);

        $response->assertRedirect(route('home').'#reservation');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reservations', [
            'customer_name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'vehicle_type' => 'SUVs',
            'message' => 'Flight arrives at 9:15.',
        ]);

        Mail::assertSent(ReservationRequestReceived::class, function (ReservationRequestReceived $mail): bool {
            $mail->assertSeeInHtml('Alex Morgan');
            $mail->assertSeeInHtml('San Francisco Airport');
            $mail->assertSeeInHtml('Downtown San Francisco');
            $mail->assertSeeInHtml('Flight arrives at 9:15.');
            $mail->assertSeeInText('alex@example.com');
            $mail->assertSeeInText('SUVs');

            return $mail->hasTo('reservations@example.com')
                && $mail->reservation->customer_name === 'Alex Morgan';
        });
    }

    public function test_a_mail_failure_keeps_the_reservation_and_logs_the_delivery_error(): void
    {
        config(['services.reservation.owner_email' => 'neluwasana4@gmail.com']);
        Mail::shouldReceive('to')
            ->once()
            ->with('neluwasana4@gmail.com')
            ->andThrow(new RuntimeException('SMTP authentication failed.'));
        Log::shouldReceive('error')
            ->once()
            ->with('Failed to email a car rental reservation request.', Mockery::on(
                fn (array $context): bool => isset($context['reservation_id'])
                    && $context['recipient'] === 'neluwasana4@gmail.com'
                    && $context['exception'] instanceof RuntimeException,
            ));

        $this->post(route('reservation-requests.store'), [
            'customer_name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'phone' => '+1 415 555 0134',
            'vehicle_type' => 'SUVs',
            'pickup_location' => 'San Francisco Airport',
            'return_location' => 'Downtown San Francisco',
            'pickup_at' => '2026-12-10T10:00',
            'return_at' => '2026-12-12T10:00',
            'message' => 'Flight arrives at 9:15.',
        ])->assertRedirect(route('home').'#reservation')
            ->assertSessionHas('warning');

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_return_must_be_after_pickup(): void
    {
        Mail::fake();

        $response = $this->from(route('home'))->post(route('reservation-requests.store'), [
            'customer_name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'phone' => '+1 415 555 0134',
            'vehicle_type' => 'SUVs',
            'pickup_location' => 'San Francisco Airport',
            'return_location' => 'Downtown San Francisco',
            'pickup_at' => '2026-12-12T10:00',
            'return_at' => '2026-12-10T10:00',
            'message' => '',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors('return_at');
        $this->assertDatabaseCount('reservations', 0);
        Mail::assertNothingSent();
    }

    public function test_an_unconfigured_owner_email_does_not_store_a_request(): void
    {
        Mail::fake();
        config(['services.reservation.owner_email' => null]);
        $this->withoutExceptionHandling();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Set RESERVATION_OWNER_EMAIL');

        try {
            $this->post(route('reservation-requests.store'), [
                'customer_name' => 'Alex Morgan',
                'email' => 'alex@example.com',
                'phone' => '+1 415 555 0134',
                'vehicle_type' => 'SUVs',
                'pickup_location' => 'San Francisco Airport',
                'return_location' => 'Downtown San Francisco',
                'pickup_at' => '2026-12-10T10:00',
                'return_at' => '2026-12-12T10:00',
                'message' => '',
            ]);
        } finally {
            $this->assertDatabaseCount('reservations', 0);
            Mail::assertNothingSent();
        }
    }
}
