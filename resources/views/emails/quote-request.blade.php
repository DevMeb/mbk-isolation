<p>Nouvelle demande de devis reçue depuis le site MBK ISOLATION :</p>

<ul>
    <li><strong>Nom :</strong> {{ $data['name'] }}</li>
    <li><strong>Email :</strong> {{ $data['email'] }}</li>
    <li><strong>Téléphone :</strong> {{ $data['phone'] }}</li>
    <li><strong>Type de client :</strong> {{ $data['client_type'] }}</li>
    <li><strong>Service :</strong> {{ $serviceTitle ?? 'Non précisé' }}</li>
    <li><strong>Localisation :</strong> {{ $data['location'] }}</li>
</ul>

<p><strong>Message :</strong></p>
<p>{!! nl2br(e($data['message'])) !!}</p>
