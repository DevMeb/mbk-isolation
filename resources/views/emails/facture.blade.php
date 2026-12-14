@php
    use App\Billing\Format;
    use App\Billing\TypeFacture;

    $avoir = $facture->type === TypeFacture::Avoir;
    $libelle = $avoir ? 'avoir' : mb_strtolower($facture->type->libelle());
    $lignes = $avoir
        ? ['Avoir' => $facture->numero, 'Montant' => Format::euros(abs($facture->net_a_payer_centimes)), 'Sur la facture' => $facture->origine?->numero]
        : ['Facture' => $facture->numero, 'Devis' => $facture->devis?->numero, 'Montant à régler' => Format::euros($facture->net_a_payer_centimes), 'Échéance' => $facture->echeance->format('d/m/Y')];
    $p = 'margin:0 0 14px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:23px;color:#001E36;';
@endphp
<x-mail.cadre :titre="ucfirst($libelle).' '.$facture->numero">
    <p style="{{ $p }}">Bonjour,</p>
    <p style="{{ $p }}">Veuillez trouver ci-joint notre {{ $libelle }}@if (! $avoir && $facture->devis), relative au devis <span style="white-space:nowrap;">{{ $facture->devis->numero }}</span>@endif.</p>

    <x-mail.recap :lignes="$lignes" />

    <p style="{{ $p }}margin-top:18px;">{{ $avoir ? 'L\'avoir' : 'Le document' }} est joint à ce mail en PDF.</p>
    <p style="{{ $p }}">Nous restons à votre disposition pour toute question.</p>
    <p style="{{ $p }}margin-bottom:4px;">Cordialement,</p>
    <x-mail.signature />
</x-mail.cadre>
