<?php
return [
    'otp_ttl'=>(int) env('OTP_TTL_MINUTES',5),
    'otp_max_attempts'=>(int) env('OTP_MAX_ATTEMPTS',5),
];
