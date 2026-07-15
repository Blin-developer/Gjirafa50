<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Rikupërimi i Fjalëkalimit') }}</title>
</head>
<body style="margin:0;padding:0;background:#f5f5f5;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.08);">
                    <tr>
                        <td style="background:linear-gradient(135deg,#FF6200,#e05500);padding:30px 40px;text-align:center;">
                            <h1 style="margin:0;color:#ffffff;font-size:26px;font-weight:800;">gjirafa<span style="color:#fff3ec;">50</span></h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 40px 10px;text-align:center;">
                            <div style="width:60px;height:60px;border-radius:50%;background:#fff3ec;display:inline-block;text-align:center;line-height:60px;margin-bottom:15px;">
                                <span style="font-size:28px;color:#FF6200;">🔑</span>
                            </div>
                            <h2 style="margin:0 0 8px;color:#1a1a1a;font-size:22px;font-weight:700;">{{ __('Rikupërimi i Fjalëkalimit') }}</h2>
                            <p style="margin:0;color:#666;font-size:14px;">
                                {{ __('Keni kërkuar rikuperimin e fjalëkalimit. Klikoni butonin më poshtë për të vendosur fjalëkalimin e ri.') }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:25px 40px;text-align:center;">
                            <a href="{{ $resetUrl }}"
                               style="display:inline-block;background:#FF6200;color:#ffffff;padding:14px 35px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:700;">
                                🔐 {{ __('Ndrysho Fjalëkalimin') }}
                            </a>
                            <p style="margin:15px 0 0;font-size:12px;color:#999;">
                                {{ __('Ky link skadon pas 60 minutave. Nëse nuk e keni kërkuar, injorojeni këtë email.') }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#1a1a1a;padding:20px 40px;text-align:center;">
                            <p style="margin:0;color:rgba(255,255,255,0.5);font-size:11px;">
                                {{ __('Gjirafa50 L.L.C. | Rr. Agim Ramadani, Nr. 50, Prishtinë') }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
