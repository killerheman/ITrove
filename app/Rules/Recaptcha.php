<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Recaptcha implements Rule
{
    private const SITEVERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    protected string $errorMessage = 'reCAPTCHA verification failed. Please try again.';

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value) || trim($value) === '') {
            $this->errorMessage = 'Please verify that you are not a robot.';

            return false;
        }

        $secret = (string) config('services.recaptcha.secret_key');

        if ($secret === '') {
            Log::error('Google reCAPTCHA secret key is missing in configuration.');
            $this->errorMessage = 'Security verification is not configured. Please try again later.';

            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post(self::SITEVERIFY_URL, [
                    'secret' => $secret,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);

            if ($response->successful() && $response->json('success') === true) {
                return true;
            }

            Log::warning('Google reCAPTCHA verification rejected submission.', [
                'status' => $response->status(),
                'error_codes' => $response->json('error-codes'),
                'ip' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Google reCAPTCHA verification request failed: ' . $e->getMessage());
        }

        $this->errorMessage = 'reCAPTCHA verification failed. Please complete the checkbox and try again.';

        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message(): string
    {
        return $this->errorMessage;
    }
}
