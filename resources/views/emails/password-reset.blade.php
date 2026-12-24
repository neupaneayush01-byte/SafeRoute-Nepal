<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     @include('partials.favicon')
    <title>Reset Your Password - SafeRoute Nepal</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f6fa; font-family:Arial,Helvetica,sans-serif; color:#243247;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
           style="background-color:#f3f6fa; padding:35px 12px;">
        <tr>
            <td align="center">

                <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
                       style="max-width:600px; background-color:#ffffff; border-radius:12px; overflow:hidden;">

                    <!-- Brand header -->
                    <tr>
                        <td align="center" style="padding:30px 25px 22px;">
                            <img src="{{ $logoUrl }}"
                                 alt="SafeRoute Nepal"
                                 width="190"
                                 style="display:block; width:190px; max-width:100%; height:auto; border:0;">

                            <p style="margin:14px 0 0; color:#64748b; font-size:13px;">
                                Safer journeys through community-powered hazard information
                            </p>
                        </td>
                    </tr>

                    <!-- Accent line -->
                    <tr>
                        <td style="height:5px; background-color:#0d9488;"></td>
                    </tr>

                    <!-- Email content -->
                    <tr>
                        <td style="padding:35px 35px 25px;">

                            <h1 style="margin:0 0 20px; color:#142b4a; font-size:25px; line-height:1.3;">
                                Reset Your Password
                            </h1>

                            <p style="font-size:15px; line-height:1.7; margin:0 0 15px;">
                                Hello {{ $user->name }},
                            </p>

                            <p style="font-size:15px; line-height:1.7; color:#475569; margin:0 0 20px;">
                                We received a request to reset the password associated with your
                                SafeRoute Nepal account.
                            </p>

                            <p style="font-size:15px; line-height:1.7; color:#475569; margin:0 0 25px;">
                                Click the button below to create a new password for your account.
                            </p>

                            <!-- Reset button -->
                            <table role="presentation" cellspacing="0" cellpadding="0" align="center"
                                   style="margin:0 auto 28px;">
                                <tr>
                                    <td align="center" bgcolor="#0d9488" style="border-radius:7px;">
                                        <a href="{{ $resetUrl }}"
                                           style="display:inline-block; padding:15px 32px; color:#ffffff;
                                                  font-size:15px; font-weight:bold; text-decoration:none;
                                                  border-radius:7px;">
                                            Reset My Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Expiry notice -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
                                   style="background-color:#eff6ff; border-left:4px solid #0d9488;
                                          border-radius:5px; margin-bottom:22px;">
                                <tr>
                                    <td style="padding:14px 16px;">
                                        <p style="margin:0; color:#334155; font-size:13px; line-height:1.6;">
                                            <strong>Security notice:</strong>
                                            This password-reset link expires in
                                            {{ $expireMinutes }} minutes and can only be used once.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size:13px; line-height:1.7; color:#64748b; margin:0 0 12px;">
                                If the button does not work, copy and paste the following link into
                                your browser:
                            </p>

                            <p style="font-size:12px; line-height:1.6; word-break:break-all; margin:0 0 22px;">
                                <a href="{{ $resetUrl }}" style="color:#0d9488;">
                                    {{ $resetUrl }}
                                </a>
                            </p>

                            <p style="font-size:14px; line-height:1.7; color:#475569; margin:0;">
                                If you did not request a password reset, you can safely ignore this
                                email. Your existing password will remain unchanged.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center"
                            style="background-color:#142b4a; padding:23px 20px;">

                            <p style="color:#ffffff; font-size:14px; font-weight:bold; margin:0 0 8px;">
                                SafeRoute Nepal
                            </p>

                            <p style="color:#cbd5e1; font-size:12px; line-height:1.6; margin:0;">
                                Promoting safer journeys through timely hazard information.
                            </p>

                            <p style="color:#94a3b8; font-size:11px; margin:13px 0 0;">
                                This is an automated email. Please do not reply.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
