<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Thanks for reaching out</title>
</head>
<body style="margin:0;padding:0;background-color:#eaf1fb;-webkit-text-size-adjust:100%;">
    {{-- Preview text shown in the inbox list --}}
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#eaf1fb;">
        I received your message and I will reply to you personally very soon.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#eaf1fb" style="background-color:#eaf1fb;">
        <tr>
            <td align="center" style="padding:32px 12px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;">

                    {{-- Header --}}
                    <tr>
                        <td bgcolor="#030a1c" style="background-color:#030a1c;background-image:linear-gradient(135deg,#030a1c 0%,#0a2a6e 100%);border-radius:20px 20px 0 0;padding:34px 36px 28px;">
                            <p style="margin:0;font-family:Arial,Helvetica,sans-serif;font-size:24px;font-weight:700;color:#ffffff;letter-spacing:-0.3px;">
                                Usman <span style="color:#3d9bff;">Adams</span>
                            </p>
                            <p style="margin:6px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#9db8e8;">Full-Stack Developer</p>
                        </td>
                    </tr>
                    <tr><td height="4" bgcolor="#1a7bff" style="background-color:#1a7bff;font-size:0;line-height:0;">&nbsp;</td></tr>

                    {{-- Body --}}
                    <tr>
                        <td bgcolor="#ffffff" style="background-color:#ffffff;padding:38px 36px 12px;">
                            <h1 style="margin:0 0 14px;font-family:Arial,Helvetica,sans-serif;font-size:26px;line-height:1.25;color:#0b1736;">
                                Thank you, {{ $firstName }}!
                            </h1>
                            <p style="margin:0 0 18px;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.65;color:#33425f;">
                                I have received your message through my portfolio. I will read it carefully and reply to you personally, usually within <strong style="color:#0b1736;">24 hours</strong>.
                            </p>

                            <p style="margin:26px 0 8px;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:#1a7bff;">
                                A copy of your message
                            </p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td bgcolor="#f1f6ff" style="background-color:#f1f6ff;border-left:4px solid #1a7bff;border-radius:6px;padding:16px 18px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.65;color:#243252;">
                                        {!! nl2br(e($body)) !!}
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:30px 0 8px;">
                                <tr>
                                    <td align="center" bgcolor="#1a7bff" style="background-color:#1a7bff;border-radius:999px;">
                                        <a href="{{ $siteUrl }}" style="display:inline-block;padding:14px 32px;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;">
                                            Visit my portfolio &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td bgcolor="#ffffff" style="background-color:#ffffff;padding:8px 36px 38px;">
                            <p style="margin:18px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#33425f;">
                                Best regards,<br>
                                <strong style="color:#0b1736;">Usman Adams</strong>
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td bgcolor="#030a1c" style="background-color:#030a1c;border-radius:0 0 20px 20px;padding:24px 36px;">
                            <p style="margin:0 0 10px;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;color:#8ea6d4;">
                                You are receiving this automatic confirmation because this email address was used on the contact form of my portfolio. If that was not you, you can safely ignore this email.
                            </p>
                            <p style="margin:0;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;">
                                @foreach ($socials as $social)
                                    <a href="{{ $social['url'] }}" style="color:#3d9bff;text-decoration:none;">{{ $social['name'] }}</a>@if (! $loop->last)<span style="color:#47608f;"> &nbsp;·&nbsp; </span>@endif
                                @endforeach
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>