@props(['titre' => config('company.name'), 'interne' => false])
@php
    $site = preg_replace('#^https?://#', '', rtrim(config('app.url'), '/'));
    $logo = rtrim(config('app.url'), '/').'/images/marque/km-isolation-logo-negatif-480.png';
@endphp
{{-- Gabarit commun des mails, à la charte (en-tête marine, filet orange, pied marine).
     Tableaux et styles en ligne uniquement : seuls compris par toutes les messageries. --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $titre }}</title>
</head>
<body bgcolor="#F5F8FA" style="margin:0;padding:0;background:#F5F8FA;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#F5F8FA" style="background:#F5F8FA;">
    <tr>
        <td align="center" style="padding:24px 12px;">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#FFFFFF" style="width:600px;max-width:100%;background:#FFFFFF;border:1px solid #D9E1E8;border-collapse:collapse;">
                <tr>
                    <td bgcolor="#001E36" style="background:#001E36;background-color:#001E36;padding:22px 32px;">
                        <a href="https://{{ $site }}" style="text-decoration:none;"><img src="{{ $logo }}" width="150" height="52" alt="{{ config('company.name') }}" style="display:block;border:0;width:150px;height:52px;color:#FFFFFF;font-family:Arial,Helvetica,sans-serif;font-size:20px;font-weight:bold;"></a>
                    </td>
                </tr>
                <tr>
                    <td bgcolor="#E8650A" height="4" style="background:#E8650A;background-color:#E8650A;height:4px;line-height:4px;font-size:0;">&nbsp;</td>
                </tr>
                <tr>
                    <td style="padding:28px 32px 24px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:23px;color:#001E36;">
                        {{ $slot }}
                    </td>
                </tr>
                <tr>
                    <td bgcolor="#001E36" style="background:#001E36;background-color:#001E36;padding:18px 32px;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:18px;color:#B8C4CF;">
                        @if ($interne)
                            Mail automatique envoyé par le site {{ $site }}. Répondre à ce mail écrit directement au client.
                        @else
                            <b style="color:#FFFFFF;">{{ config('company.name') }}</b> — Calorifuge et isolation des gaines de ventilation<br>
                            {{ config('company.area') }}<br>
                            <a href="https://{{ $site }}" style="color:#F7B27A;text-decoration:none;">{{ $site }}</a>
                        @endif
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
