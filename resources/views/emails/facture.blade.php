@php use App\Billing\Format; use App\Billing\TypeFacture; @endphp
<!DOCTYPE html>
<html lang="fr">
<body style="font-family: Arial, sans-serif; color: #1c2027; line-height: 1.5;">
    <p>Bonjour,</p>
    @if ($facture->type === TypeFacture::Avoir)
        <p>Veuillez trouver ci-joint notre avoir <strong>{{ $facture->numero }}</strong> d'un montant de {{ Format::euros(abs($facture->net_a_payer_centimes)) }}@if($facture->origine), sur la facture {{ $facture->origine->numero }}@endif.</p>
    @else
        <p>Veuillez trouver ci-joint notre {{ mb_strtolower($facture->type->libelle()) }} <strong>{{ $facture->numero }}</strong>@if($facture->devis), relative au devis {{ $facture->devis->numero }}@endif.</p>
        <p>Montant à régler : <strong>{{ Format::euros($facture->net_a_payer_centimes) }}</strong>, échéance le {{ $facture->echeance->format('d/m/Y') }}.</p>
    @endif
    <p>Nous restons à votre disposition pour toute question.</p>
    <p>Cordialement,<br>{{ config('company.name') }}@if(config('company.phone'))<br>{{ config('company.phone') }}@endif</p>
</body>
</html>
