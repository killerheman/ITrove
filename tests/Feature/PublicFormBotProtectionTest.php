<?php

namespace Tests\Feature;

use App\Rules\Recaptcha;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicFormBotProtectionTest extends TestCase
{
    public function test_recaptcha_rule_rejects_empty_token(): void
    {
        Config::set('services.recaptcha.secret_key', 'test-secret');

        $rule = new Recaptcha();

        $this->assertFalse($rule->passes('g-recaptcha-response', ''));
        $this->assertSame('Please verify that you are not a robot.', $rule->message());
    }

    public function test_recaptcha_rule_rejects_missing_secret_key(): void
    {
        Config::set('services.recaptcha.secret_key', '');

        $rule = new Recaptcha();

        $this->assertFalse($rule->passes('g-recaptcha-response', 'some-token'));
        $this->assertSame('Security verification is not configured. Please try again later.', $rule->message());
    }

    public function test_recaptcha_rule_passes_when_google_returns_success(): void
    {
        Config::set('services.recaptcha.secret_key', 'live-secret-key');

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
            ], 200),
        ]);

        $rule = new Recaptcha();

        $this->assertTrue($rule->passes('g-recaptcha-response', 'valid-token'));
    }

    public function test_recaptcha_rule_fails_when_google_rejects_token(): void
    {
        Config::set('services.recaptcha.secret_key', 'live-secret-key');

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ], 200),
        ]);

        $rule = new Recaptcha();

        $this->assertFalse($rule->passes('g-recaptcha-response', 'bad-token'));
    }

    public function test_contact_form_rejects_submission_without_recaptcha_token(): void
    {
        Mail::fake();

        $response = $this->from('/contact-us')->post('/contact-us', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '9876543210',
            'subject' => 'Web App',
            'message' => 'Hello, I need a website.',
        ]);

        $response->assertRedirect('/contact-us');
        $response->assertSessionHasErrors('g-recaptcha-response');
        Mail::assertNothingSent();
    }

    public function test_contact_form_rejects_submission_when_recaptcha_fails(): void
    {
        Mail::fake();
        Config::set('services.recaptcha.secret_key', 'live-secret-key');

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => false,
            ], 200),
        ]);

        $response = $this->from('/contact-us')->post('/contact-us', [
            'name' => 'Bot User',
            'email' => 'bot@example.com',
            'phone' => '9876543210',
            'subject' => 'Spam',
            'message' => 'Buy cheap SEO',
            'g-recaptcha-response' => 'invalid-token',
        ]);

        $response->assertRedirect('/contact-us');
        $response->assertSessionHasErrors('g-recaptcha-response');
        Mail::assertNothingSent();
    }

    public function test_contact_form_rejects_filled_honeypot(): void
    {
        Mail::fake();
        Config::set('services.recaptcha.secret_key', 'live-secret-key');

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
            ], 200),
        ]);

        $response = $this->from('/contact-us')->post('/contact-us', [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'phone' => '9876543210',
            'subject' => 'Spam',
            'message' => 'Spam message',
            'website' => 'https://spam.example',
            'g-recaptcha-response' => 'valid-token',
        ]);

        $response->assertRedirect('/contact-us');
        $response->assertSessionHasErrors('website');
        Mail::assertNothingSent();
    }

    public function test_quote_form_rejects_submission_without_recaptcha_token(): void
    {
        Mail::fake();

        $response = $this->from('/get-quote')->post('/get-quote', [
            'name' => 'Quote User',
            'email' => 'quote@example.com',
            'phone' => '9876543210',
            'service' => 'Other Bespoke Project',
            'description' => 'Need a custom portal.',
        ]);

        $response->assertRedirect('/get-quote');
        $response->assertSessionHasErrors('g-recaptcha-response');
        Mail::assertNothingSent();
    }

    public function test_quote_form_rejects_filled_honeypot(): void
    {
        Mail::fake();
        Config::set('services.recaptcha.secret_key', 'live-secret-key');

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response([
                'success' => true,
            ], 200),
        ]);

        $response = $this->from('/get-quote')->post('/get-quote', [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'phone' => '9876543210',
            'service' => 'Other Bespoke Project',
            'description' => 'Spam quote',
            'website' => 'https://spam.example',
            'g-recaptcha-response' => 'valid-token',
        ]);

        $response->assertRedirect('/get-quote');
        $response->assertSessionHasErrors('website');
        Mail::assertNothingSent();
    }

    public function test_newsletter_form_rejects_filled_honeypot(): void
    {
        Mail::fake();

        $response = $this->from('/')->post('/news-letter', [
            'email' => 'bot@example.com',
            'website' => 'https://spam.example',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors('website');
        Mail::assertNothingSent();
    }

    public function test_public_forms_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact-us', [])->assertStatus(302);
        }

        $this->post('/contact-us', [])->assertStatus(429);
    }
}
