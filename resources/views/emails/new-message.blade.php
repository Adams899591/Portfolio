<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>New portfolio message</title>
</head>
<body style="margin:0;padding:0;background-color:#eaf1fb;-webkit-text-size-adjust:100%;">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#eaf1fb;">
        {{ $name }} just sent you a message from your portfolio.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#eaf1fb" style="background-color:#eaf1fb;">
        <tr>
            <td align="center" style="padding:32px 12px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;">

                    {{-- Header --}}
                    <tr>
                        <td bgcolor="#030a1c" style="background-color:#030a1c;background-image:linear-gradient(135deg,#030a1c 0%,#0a2a6e 100%);border-radius:20px 20px 0 0;padding:32px 36px 26px;">
                            <span style="display:inline-block;padding:6px 14px;border-radius:999px;background-color:#0b2a78;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#7cc4ff;">
                                New message
                            </span>
                            <p style="margin:16px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:24px;line-height:1.3;font-weight:700;color:#ffffff;">
                                Someone just used your portfolio
                            </p>
                        </td>
                    </tr>
                    <tr><td height="4" bgcolor="#1a7bff" style="background-color:#1a7bff;font-size:0;line-height:0;">&nbsp;</td></tr>

                    {{-- Body --}}
                    <tr>
                        <td bgcolor="#ffffff" style="background-color:#ffffff;padding:34px 36px 12px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#243252;">
                                <tr>
                                    <td width="90" style="padding:8px 0;color:#6c7b9c;">Name</td>
                                    <td style="padding:8px 0;font-weight:700;color:#0b1736;">{{ $name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;border-top:1px solid #e6edf8;color:#6c7b9c;">Email</td>
                                    <td style="padding:8px 0;border-top:1px solid #e6edf8;"><a href="mailto:{{ $email }}" style="color:#1a7bff;text-decoration:none;font-weight:700;">{{ $email }}</a></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;border-top:1px solid #e6edf8;color:#6c7b9c;">Received</td>
                                    <td style="padding:8px 0;border-top:1px solid #e6edf8;color:#0b1736;">{{ $sentAt }}</td>
                                </tr>
                                @if ($ip)
                                    <tr>
                                        <td style="padding:8px 0;border-top:1px solid #e6edf8;color:#6c7b9c;">IP address</td>
                                        <td style="padding:8px 0;border-top:1px solid #e6edf8;color:#0b1736;">{{ $ip }}</td>
                                    </tr>
                                @endif
                            </table>

                            <p style="margin:26px 0 8px;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:#1a7bff;">
                                Message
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
                                        <a href="mailto:{{ $email }}?subject={{ rawurlencode('Re: your message on my portfolio') }}" style="display:inline-block;padding:14px 32px;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:700;color:#ffffff;text-decoration:none;">
                                            Reply to {{ $name }} &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr><td bgcolor="#ffffff" height="30" style="background-color:#ffffff;font-size:0;line-height:0;">&nbsp;</td></tr>

                    {{-- Footer --}}
                    <tr>
                        <td bgcolor="#030a1c" style="background-color:#030a1c;border-radius:0 0 20px 20px;padding:20px 36px;">
                            <p style="margin:0;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;color:#8ea6d4;">
                                Sent from the contact form of your portfolio. The visitor has also received an automatic confirmation email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>