@extends('billing.pdf.layout')
@php use App\Billing\Format; use App\Billing\TypeFacture; @endphp
@section('titre', $facture->type->titre().' '.$facture->numero)

@section('cartouche')
    <div class="titre-doc">{{ $facture->type->titre() }}</div>
    <div>N° <strong>{{ $facture->numero }}</strong></div>
    <div>Date d'émission : {{ $facture->date_emission->format('d/m/Y') }}</div>
    <div>Date de la prestation : {{ $facture->date_prestation->format('d/m/Y') }}</div>
    <div>Échéance : <strong>{{ $facture->echeance->format('d/m/Y') }}</strong></div>
    @if ($facture->devis)
        <div>Devis {{ $facture->devis->numero }}</div>
    @endif
    @if ($facture->origine)
        <div>Avoir sur facture {{ $facture->origine->numero }}</div>
    @endif
@endsection

@section('contenu')
<table width="100%">
    <tr>
        <td style="vertical-align:top">
            <strong>Chantier</strong><br>
            @if ($facture->chantier_adresse)
                {{ $facture->chantier_adresse }}<br>
            @endif
            {{ $facture->chantier_code_postal }} {{ $facture->chantier_ville }}
        </td>
        <td style="vertical-align:top; width:46%">
            <div class="encadre">
                <strong>Client</strong><br>
                {{ $facture->client_nom }}<br>
                @if ($facture->client_adresse)
                    {{ $facture->client_adresse }}<br>
                @endif
                {{ $facture->client_code_postal }} {{ $facture->client_ville }}
                @if ($facture->client_siren)
                    <br>SIREN {{ trim(chunk_split($facture->client_siren, 3, ' ')) }}
                @endif
                @if ($facture->client_tva)
                    <br>TVA {{ $facture->client_tva }}
                @endif
            </div>
        </td>
    </tr>
</table>

@if ($facture->motif)
    <p style="margin-top:10pt"><strong>Motif :</strong> {{ $facture->motif }}</p>
@endif

<table class="lignes">
    <thead>
        <tr><th>Désignation</th><th class="centre">Qté</th><th class="centre">U.</th><th class="droite">PU HT</th><th class="droite">Total HT</th></tr>
    </thead>
    <tbody>
    @foreach ($facture->lignes as $ligne)
        <tr>
            <td>
                <strong>{{ $ligne->designation }}</strong>
                @if ($ligne->description)
                    <br><span class="gris">{{ $ligne->description }}</span>
                @endif
            </td>
            <td class="centre">{{ Format::quantite($ligne->quantite) }}</td>
            <td class="centre">{{ $ligne->unite }}</td>
            <td class="droite">{{ Format::euros($ligne->prix_unitaire_centimes) }}</td>
            <td class="droite">{{ Format::euros($ligne->total_ht_centimes) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<table class="totaux">
    <tr><td>Total HT</td><td class="droite"><strong>{{ Format::euros($facture->total_ht_centimes) }}</strong></td></tr>
    @if ($facture->regime_tva->mention())
        <tr><td>TVA</td><td class="droite">Autoliquidation</td></tr>
    @else
        <tr><td>{{ $facture->regime_tva->libelle() }}</td><td class="droite">{{ Format::euros($facture->total_tva_centimes) }}</td></tr>
        <tr><td>Total TTC</td><td class="droite">{{ Format::euros($facture->total_ttc_centimes) }}</td></tr>
    @endif
    @if ($facture->deductions_centimes)
        <tr><td>Acomptes déjà facturés <span style="white-space:nowrap">({{ $facture->acomptes_deduits }})</span></td><td class="droite">− {{ Format::euros($facture->deductions_centimes) }}</td></tr>
    @endif
    @if ($facture->retenue_centimes)
        <tr><td>Retenue de garantie ({{ Format::pourcentage($facture->retenue_garantie_pourcentage) }})</td><td class="droite">− {{ Format::euros($facture->retenue_centimes) }}</td></tr>
    @endif
    <tr class="net"><td>{{ $facture->type === TypeFacture::Avoir ? 'Montant de l\'avoir' : 'Net à payer' }}</td><td class="droite">{{ Format::euros($facture->net_a_payer_centimes) }}</td></tr>
</table>

<div class="mentions">
    @if ($facture->regime_tva->mention())
        <strong>{{ $facture->regime_tva->mention() }}</strong><br>
    @endif
    @if ($facture->type !== TypeFacture::Avoir)
        Échéance : {{ $facture->echeance->format('d/m/Y') }}{{ $facture->echeance->equalTo($facture->date_emission) ? ' (paiement à réception)' : '' }}. Pas d'escompte pour paiement anticipé.<br>
        En cas de retard de paiement, des pénalités de retard sont exigibles au taux annuel de trois fois le taux d'intérêt légal.<br>
        Indemnité forfaitaire pour frais de recouvrement : 40 € (article L441-10 du Code de commerce).
    @endif
</div>
@endsection
