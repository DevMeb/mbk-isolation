<!DOCTYPE html>
<html lang="fr">
<body style="font-family: Arial, sans-serif; color: #1c2027; line-height: 1.5;">
    <p>Bonjour,</p>
    <p>Veuillez trouver ci-joint notre devis <strong>{{ $devis->numero }}</strong> pour votre chantier
        {{ trim(($devis->chantier_adresse ? $devis->chantier_adresse.', ' : '').$devis->chantier_code_postal.' '.$devis->chantier_ville) }}.</p>
    <p>Il est valable jusqu'au {{ $devis->valide_jusqu_au->format('d/m/Y') }}. Pour l'accepter, renvoyez-le daté et signé, avec la mention « Bon pour accord ».</p>
    <p>Nous restons à votre disposition pour toute question.</p>
    <p>Cordialement,<br>{{ config('company.name') }}@if(config('company.phone'))<br>{{ config('company.phone') }}@endif</p>
</body>
</html>
