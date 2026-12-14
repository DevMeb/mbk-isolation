Bonjour,

Veuillez trouver ci-joint notre devis {!! $devis->numero !!} pour votre chantier {!! trim(($devis->chantier_adresse ? $devis->chantier_adresse.', ' : '').$devis->chantier_code_postal.' '.$devis->chantier_ville) !!}.
Il est valable jusqu'au {!! $devis->valide_jusqu_au->format('d/m/Y') !!}.

Le devis est joint à ce mail en PDF. Pour l'accepter, renvoyez-le daté et signé, avec la mention « Bon pour accord ».

Nous restons à votre disposition pour toute question.

Cordialement,
@include('emails.partials.signature-text')
