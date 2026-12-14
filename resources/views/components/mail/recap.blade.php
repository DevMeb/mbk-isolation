@props(['lignes'])
{{-- Encadré récapitulatif : $lignes = [libellé => valeur] ; une valeur vide n'affiche pas sa ligne. --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#F5F8FA" style="background:#F5F8FA;border:1px solid #D9E1E8;border-radius:4px;">
    <tr>
        <td style="padding:12px 18px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                @foreach ($lignes as $libelle => $valeur)
                    @continue(blank($valeur))
                    <tr>
                        <td style="padding:7px 12px 7px 0;width:130px;vertical-align:top;font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:20px;color:#4B5A6E;">{{ $libelle }}</td>
                        <td style="padding:7px 0;vertical-align:top;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:20px;font-weight:bold;color:#001E36;">{{ $valeur }}</td>
                    </tr>
                @endforeach
            </table>
        </td>
    </tr>
</table>
