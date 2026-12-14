@php
    $telephone = config('company.phone');
    $email = config('company.email');
@endphp
{{-- Signature des mails envoyés aux clients (même dessin que la page /signature). --}}
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:6px;">
    <tr>
        <td style="border-left:3px solid #E8650A;padding:2px 0 2px 12px;font-family:Arial,Helvetica,sans-serif;">
            <div style="font-size:15px;font-weight:bold;color:#001E36;">{{ config('company.signature.nom') }}</div>
            <div style="font-size:13px;color:#4B5A6E;">{{ config('company.signature.titre') }} — {{ config('company.name') }}</div>
            @if ($telephone || $email)
                <div style="font-size:13px;line-height:20px;color:#001E36;margin-top:6px;">
                    @if ($telephone)
                        Tél. <a href="{{ \App\Showcase\Telephone::lien($telephone) }}" style="color:#001E36;text-decoration:none;">{{ $telephone }}</a><br>
                    @endif
                    @if ($email)
                        <a href="mailto:{{ $email }}" style="color:#C2540A;text-decoration:none;">{{ $email }}</a>
                    @endif
                </div>
            @endif
        </td>
    </tr>
</table>
