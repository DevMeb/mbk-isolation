@extends('billing.pdf.layout')
@php use App\Billing\Format; @endphp
@section('titre', 'Devis '.$devis->numero)

@section('cartouche')
    <div class="titre-doc">DEVIS</div>
    <div>N° <strong>{{ $devis->numero }}</strong></div>
    <div>Date : {{ $devis->date->format('d/m/Y') }}</div>
    <div>Valable jusqu'au {{ $devis->valide_jusqu_au->format('d/m/Y') }}</div>
@endsection

@section('contenu')
<table width="100%">
    <tr>
        <td style="vertical-align:top">
            <strong>Chantier</strong><br>
            @if ($devis->chantier_adresse)
                {{ $devis->chantier_adresse }}<br>
            @endif
            {{ $devis->chantier_code_postal }} {{ $devis->chantier_ville }}
        </td>
        <td style="vertical-align:top; width:46%">
            <div class="encadre">
                <strong>Client</strong><br>
                {{ $devis->client->nom }}<br>
                @if ($devis->client->adresse)
                    {{ $devis->client->adresse }}<br>
                @endif
                {{ $devis->client->code_postal }} {{ $devis->client->ville }}
                @if ($devis->client->siren)
                    <br>SIREN {{ trim(chunk_split($devis->client->siren, 3, ' ')) }}
                @endif
            </div>
        </td>
    </tr>
</table>

<table class="lignes">
    <thead>
        <tr><th>Désignation</th><th class="centre">Qté</th><th class="centre">U.</th><th class="droite">PU HT</th><th class="droite">Total HT</th></tr>
    </thead>
    <tbody>
    @foreach($devis->lignes as $ligne)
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
    <tr><td>Total HT</td><td class="droite"><strong>{{ Format::euros($devis->total_ht_centimes) }}</strong></td></tr>
    @if($devis->regime_tva->mention())
        <tr><td>TVA</td><td class="droite">Autoliquidation</td></tr>
    @else
        <tr><td>{{ $devis->regime_tva->libelle() }}</td><td class="droite">{{ Format::euros($devis->total_tva_centimes) }}</td></tr>
    @endif
    <tr class="net"><td>{{ $devis->regime_tva->mention() ? 'Net à payer' : 'Total TTC' }}</td><td class="droite">{{ Format::euros($devis->total_ttc_centimes) }}</td></tr>
</table>

<div class="mentions">
    @if ($devis->regime_tva->mention())
        <strong>{{ $devis->regime_tva->mention() }}</strong><br>
    @endif
    Acompte de {{ Format::pourcentage($devis->acompte_pourcentage) }} à la commande, solde à réception de la facture finale.<br>
    Bon pour accord — date, signature et cachet du client :
</div>
<div style="border:0.8pt dashed #9aa3b0; height:48pt; margin-top:4pt"></div>
@endsection
