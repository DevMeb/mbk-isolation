@php
    $chantier = trim(($devis->chantier_adresse ? $devis->chantier_adresse.', ' : '').$devis->chantier_code_postal.' '.$devis->chantier_ville);
    $p = 'margin:0 0 14px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:23px;color:#001E36;';
@endphp
<x-mail.cadre :titre="'Devis '.$devis->numero">
    <p style="{{ $p }}">Bonjour,</p>
    <p style="{{ $p }}">Veuillez trouver ci-joint notre devis pour votre chantier.</p>

    <x-mail.recap :lignes="[
        'Devis' => $devis->numero,
        'Chantier' => $chantier,
        'Valable jusqu\'au' => $devis->valide_jusqu_au->format('d/m/Y'),
    ]" />

    <p style="{{ $p }}margin-top:18px;">Le devis est joint à ce mail en PDF. Pour l'accepter, renvoyez-le daté et signé, avec la mention « Bon pour accord ».</p>
    <p style="{{ $p }}">Nous restons à votre disposition pour toute question.</p>
    <p style="{{ $p }}margin-bottom:4px;">Cordialement,</p>
    <x-mail.signature />
</x-mail.cadre>
