<p>Nouvelle demande de devis reçue depuis le site {{ config('company.name') }} :</p>

<ul>
    <li><strong>Nom :</strong> {{ $data['name'] }}</li>
    @if (! empty($data['company']))
        <li><strong>Entreprise :</strong> {{ $data['company'] }}</li>
    @endif
    <li><strong>Email :</strong> {{ $data['email'] }}</li>
    <li><strong>Téléphone :</strong> {{ $data['phone'] }}</li>
    <li><strong>Type de client :</strong> {{ \App\Quotes\ClientType::labelFor($data['client_type'] ?? null) }}</li>
    <li><strong>Service :</strong> {{ $serviceTitle ?? 'Non précisé' }}</li>
    <li><strong>Localisation :</strong> {{ $data['location'] }}</li>
</ul>

<p><strong>Message :</strong></p>
<p>{!! nl2br(e($data['message'])) !!}</p>
