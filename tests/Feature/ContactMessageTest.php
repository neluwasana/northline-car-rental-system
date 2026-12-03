<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_valid_contact_message_is_saved_and_emailed_to_the_contact_address(): void
    {
        Mail::fake();

        $response = $this->post(route('contact-messages.store'), [
            'name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'phone' => '+1 415 555 0134',
            'message' => 'I have a question about vehicle options.',
        ]);

        $response->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_success');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'phone' => '+1 415 555 0134',
            'message' => 'I have a question about vehicle options.',
        ]);

        Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail): bool {
            $mail->assertSeeInHtml('Alex Morgan');
            $mail->assertSeeInHtml('I have a question about vehicle options.');
            $mail->assertSeeInText('alex@example.com');

            return $mail->hasTo('neluwasana4@gmail.com')
                && $mail->hasReplyTo('alex@example.com');
        });
    }

    public function test_a_contact_message_mail_failure_keeps_the_message_and_shows_a_warning(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->with('neluwasana4@gmail.com')
            ->andThrow(new RuntimeException('SMTP authentication failed.'));
        Log::shouldReceive('error')
            ->once()
            ->with('Failed to email a contact message.', Mockery::on(
                fn (array $context): bool => isset($context['contact_message_id'])
                    && $context['recipient'] === 'neluwasana4@gmail.com'
                    && $context['exception'] instanceof RuntimeException,
            ));

        $this->post(route('contact-messages.store'), [
            'name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'phone' => '+1 415 555 0134',
            'message' => 'I have a question about vehicle options.',
        ])->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_warning');

        $this->assertDatabaseCount('contact_messages', 1);
    }
}
