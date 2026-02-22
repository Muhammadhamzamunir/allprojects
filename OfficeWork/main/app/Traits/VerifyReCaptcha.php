<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait VerifyReCaptcha
{
    /**
     * @param $request
     * @return bool
     */
    protected function verifyCaptcha($request): bool
    {
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_V3_SECRET'),
            'response' => $request->recaptchaToken,
        ]);

        $captchaValidation = $response->json();

        if (!$captchaValidation['success'] || $captchaValidation['score'] < 0.5) {
            return false;
        }

        return true;
    }
}
