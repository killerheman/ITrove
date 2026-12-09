@php
    $recaptchaSiteKey = config('services.recaptcha.site_key');
    $honeypotId = 'website-honeypot-' . ($id ?? 'form');
@endphp

<div style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
    <label for="{{ $honeypotId }}">Website</label>
    <input type="text" id="{{ $honeypotId }}" name="website" value="" tabindex="-1" autocomplete="off">
</div>

<div class="col-lg-12 col-md-12 col-sm-12 form-group text-center mt-2 mb-2">
    @if(!empty($recaptchaSiteKey))
        <div class="d-inline-block">
            <div class="g-recaptcha"
                 data-sitekey="{{ $recaptchaSiteKey }}"
                 data-callback="onRecaptchaVerified"
                 data-expired-callback="onRecaptchaExpired"></div>
        </div>
    @else
        <div class="alert alert-warning d-inline-block mb-0 py-2 px-3" role="alert" style="font-size: 13px;">
            Google reCAPTCHA is not configured.
        </div>
    @endif

    @error('g-recaptcha-response')
        <div class="text-danger mt-2" style="font-size: 13px; font-weight: 500;">
            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
        </div>
    @enderror

    <div class="text-danger mt-2 d-none recaptcha-client-error" style="font-size: 13px; font-weight: 500;">
        <i class="fas fa-exclamation-circle mr-1"></i> Please verify that you are not a robot.
    </div>
</div>

@once
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        function onRecaptchaVerified() {
            document.querySelectorAll('.recaptcha-client-error').forEach(function (el) {
                el.classList.add('d-none');
            });
        }

        function onRecaptchaExpired() {
            if (window.grecaptcha) {
                window.grecaptcha.reset();
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form').forEach(function (form) {
                if (!form.querySelector('.g-recaptcha')) {
                    return;
                }

                form.addEventListener('submit', function (event) {
                    var tokenField = form.querySelector('textarea[name="g-recaptcha-response"]');
                    var errorEl = form.querySelector('.recaptcha-client-error');

                    if (window.grecaptcha && (!tokenField || !tokenField.value.trim())) {
                        event.preventDefault();
                        if (errorEl) {
                            errorEl.classList.remove('d-none');
                        }
                    }
                });
            });
        });
    </script>
@endonce
