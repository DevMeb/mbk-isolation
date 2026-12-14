@php
    use App\Billing\Format;
    use App\Billing\TypeFacture;

    $avoir = $facture->type === TypeFacture::Avoir;
@endphp
Bonjour,

@if ($avoir)
Veuillez trouver ci-joint notre avoir {!! $facture->numero !!} d'un montant de {!! Format::euros(abs($facture->net_a_payer_centimes)) !!}@if ($facture->origine), sur la facture {!! $facture->origine->numero !!}@endif.
@else
Veuillez trouver ci-joint notre {!! mb_strtolower($facture->type->libelle()) !!} {!! $facture->numero !!}@if ($facture->devis), relative au devis {!! $facture->devis->numero !!}@endif.
Montant à régler : {!! Format::euros($facture->net_a_payer_centimes) !!}, échéance le {!! $facture->echeance->format('d/m/Y') !!}.
@endif

Le document est joint à ce mail en PDF.

Nous restons à votre disposition pour toute question.

Cordialement,
@include('emails.partials.signature-text')
