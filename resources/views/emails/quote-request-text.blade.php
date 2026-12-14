Nouvelle demande de devis — {!! config('company.name') !!}
Reçue le {!! $recueA !!} depuis le formulaire du site.

Nom : {!! $data['name'] ?? '' !!}
@if (! empty($data['company']))
Entreprise : {!! $data['company'] !!}
@endif
Client : {!! \App\Quotes\ClientType::labelFor($data['client_type'] ?? null) !!}
Service : {!! $serviceTitle ?? 'Non précisé' !!}
Lieu : {!! $data['location'] ?? '' !!}
Téléphone : {!! $data['phone'] ?? '' !!}
E-mail : {!! $data['email'] ?? '' !!}

Message du client :
{!! $data['message'] ?? '' !!}

Répondre à ce mail écrit directement au client.
Créer le devis dans l'espace de gestion : {!! route('admin.demandes.index') !!}
