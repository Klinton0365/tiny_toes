<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    public function test_valid_contact_submission_sends_an_email_and_returns_to_the_contact_section(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => 'Asha Rao',
            'email' => 'asha@example.com',
            'message' => 'I would like to know more about Japa care.',
            'plan' => 'Japa Care',
            'honey' => '',
        ]);

        $response
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact-success');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->hasTo('klinton.developer365@gmail.com')
                && $mail->name === 'Asha Rao'
                && $mail->email === 'asha@example.com'
                && $mail->body === 'I would like to know more about Japa care.'
                && $mail->plan === 'Japa Care';
        });
    }

    public function test_invalid_contact_submission_returns_validation_errors_without_sending_email(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.store'), [
            'name' => 'Asha Rao',
            'email' => 'not-an-email',
            'message' => 'Please contact me.',
            'honey' => '',
        ]);

        $response->assertSessionHasErrors(['email']);

        Mail::assertNothingSent();
    }
}
