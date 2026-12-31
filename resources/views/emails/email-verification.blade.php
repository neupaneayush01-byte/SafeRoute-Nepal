<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.favicon')
    <title>Verify Your Email - SafeRoute Nepal</title>
</head>
<body style="margin:0; padding:30px 15px; background-color:#f3f4f6; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">

    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden;">

        <div style="padding:30px 25px; text-align:center; background:#ffffff; border-bottom:1px solid #e5e7eb;">
            <img src="{{ $logoUrl }}"
                 alt="SafeRoute Nepal"
                 style="max-width:180px; height:auto;">
        </div>

        <div style="padding:35px 30px;">

            <h1 style="margin:0 0 18px; color:#111827; font-size:25px;">
                Verify Your Email Address
            </h1>

            <p style="font-size:15px; line-height:1.7; color:#4b5563;">
                Hello {{ $user->name }},
            </p>

            <p style="font-size:15px; line-height:1.7; color:#4b5563;">
                Thank you for registering with <strong>SafeRoute Nepal</strong>.
                Please verify your email address to activate access to your account.
            </p>

            <div style="margin:30px 0; text-align:center;">
                <a href="{{ $verificationUrl }}"
                   style="display:inline-block; padding:14px 28px; background:#2563eb; color:#ffffff; text-decoration:none; border-radius:7px; font-weight:bold; font-size:15px;">
                    Verify Email Address
                </a>
            </div>

            <p style="margin:25px 0 12px; text-align:center; font-size:14px; color:#6b7280;">
                Or enter this verification code on SafeRoute Nepal:
            </p>

            <div style="margin:0 auto 25px; padding:18px; max-width:260px; text-align:center; background:#f3f4f6; border:1px dashed #9ca3af; border-radius:8px;">
                <span style="font-size:30px; letter-spacing:8px; font-weight:bold; color:#111827;">
                    {{ $verificationCode }}
                </span>
            </div>

            <p style="font-size:14px; line-height:1.7; color:#6b7280;">
                This verification code expires in {{ $expiryMinutes }} minutes.
                The verification link has a separate expiry time.
            </p>

            <p style="font-size:14px; line-height:1.7; color:#6b7280;">
                If you did not create a SafeRoute Nepal account, you can safely ignore this email.
            </p>

        </div>

        <div style="padding:22px 25px; text-align:center; background:#f9fafb; border-top:1px solid #e5e7eb;">
            <p style="margin:0; font-size:12px; color:#9ca3af;">
                &copy; {{ date('Y') }} SafeRoute Nepal. All rights reserved.
            </p>
            <p style="margin:8px 0 0; font-size:12px; color:#9ca3af;">
                Promoting safer journeys through community-powered information.
            </p>
        </div>

    </div>

</body>
</html>
