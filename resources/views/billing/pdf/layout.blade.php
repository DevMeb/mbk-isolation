@php use App\Billing\Format; @endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>@yield('titre')</title>
<style>
    @page { margin: 22mm 18mm 20mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 9.5pt; color: #1c2027; line-height: 1.4; }
    .marque { font-size: 20pt; font-weight: bold; font-style: italic; color: #001E36; letter-spacing: -0.5pt; }
    .marque-trait { display: inline-block; width: 22pt; height: 5pt; background: #E8650A; margin-left: 3pt; }
    .sous-marque { font-size: 6.5pt; letter-spacing: 3pt; font-weight: bold; color: #001E36; }
    .gris { color: #535c6a; }
    .entete td { vertical-align: top; }
    .titre-doc { font-size: 15pt; font-weight: bold; color: #001E36; text-align: right; }
    .filet { height: 3pt; background: #E8650A; margin: 12pt 0; }
    .encadre { background: #f3f5f8; padding: 7pt 9pt; }
    table.lignes { width: 100%; border-collapse: collapse; margin-top: 14pt; }
    table.lignes th { background: #001E36; color: #fff; padding: 5pt 6pt; text-align: left; font-size: 8.5pt; }
    table.lignes td { padding: 6pt; border-bottom: 0.6pt solid #dce0e6; vertical-align: top; }
    .droite { text-align: right; white-space: nowrap; }
    .centre { text-align: center; white-space: nowrap; }
    table.totaux { margin-top: 10pt; margin-left: auto; width: 46%; border-collapse: collapse; }
    table.totaux td { padding: 3pt 5pt; }
    .net { background: #001E36; color: #fff; font-weight: bold; }
    .mentions { margin-top: 14pt; font-size: 8pt; color: #535c6a; }
    .pied { position: fixed; bottom: -12mm; left: 0; right: 0; font-size: 7pt; color: #535c6a; text-align: center; }
</style>
</head>
<body>
@php
    $c = config('company');
    $identite = implode(' — ', array_filter([
        $c['name'].($c['legal_form'] ? ', '.$c['legal_form'] : '').($c['capital'] ? ' au capital de '.$c['capital'] : ''),
        $c['siret'] ? 'SIRET '.$c['siret'] : null,
        $c['rcs'],
        $c['vat'] ? 'TVA '.$c['vat'] : null,
    ]));
    $assurance = $c['insurance_name'] ? implode(', ', array_filter([
        'Assurance : '.$c['insurance_name'],
        $c['insurance_policy'] ? 'contrat '.$c['insurance_policy'] : null,
        $c['insurance_zone'] ? 'couverture : '.$c['insurance_zone'] : null,
    ])) : null;
    $contact = implode(' — ', array_filter([$c['email'], $c['phone']]));
@endphp
<div class="pied">
    {{ $identite }}
    @if ($assurance)
        <br>{{ $assurance }}
    @endif
</div>
<table class="entete" width="100%">
    <tr>
        <td>
            <div class="marque">MBK<span class="marque-trait"></span></div>
            <div class="sous-marque">ISOLATION</div>
            <div class="gris" style="margin-top:6pt">
                @if ($c['address'])
                    {{ $c['address'] }}<br>
                @endif
                @if ($c['siret'])
                    SIRET {{ $c['siret'] }}<br>
                @endif
                {{ $contact }}
            </div>
        </td>
        <td style="text-align:right">@yield('cartouche')</td>
    </tr>
</table>
<div class="filet"></div>
@yield('contenu')
</body>
</html>
