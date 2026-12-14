@php
    // Adresse encodée (RFC 6068) : une apostrophe reste valable, un « ?cc= » glissé dans le champ n'ajoute aucun destinataire
    $mailto = 'mailto:'.str_replace('%40', '@', rawurlencode($data['email'] ?? '')).'?subject='.rawurlencode('Votre demande de devis — '.config('company.name'));
@endphp
<x-mail.cadre titre="Nouvelle demande de devis" :interne="true">
    <h1 style="margin:0 0 4px;font-family:Arial,Helvetica,sans-serif;font-size:22px;line-height:28px;color:#001E36;">Nouvelle demande de devis</h1>
    <p style="margin:0 0 18px;font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:20px;color:#4B5A6E;">Reçue le {{ $recueA }} depuis le formulaire du site.</p>

    <x-mail.recap :lignes="[
        'Nom' => $data['name'] ?? null,
        'Entreprise' => $data['company'] ?? null,
        'Client' => \App\Quotes\ClientType::labelFor($data['client_type'] ?? null),
        'Service' => $serviceTitle ?? 'Non précisé',
        'Lieu' => $data['location'] ?? null,
        'Téléphone' => $data['phone'] ?? null,
        'E-mail' => $data['email'] ?? null,
    ]" />

    <p style="margin:20px 0 6px;font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:20px;color:#4B5A6E;">Message du client</p>
    <div style="border-left:3px solid #E8650A;background:#F5F8FA;padding:12px 16px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:23px;color:#001E36;">{!! nl2br(e($data['message'] ?? '')) !!}</div>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:24px;">
        <tr>
            @if (! empty($data['email']))
                <td style="padding:0 10px 10px 0;"><x-mail.bouton :href="$mailto">Répondre à {{ $data['name'] ?? 'ce client' }}</x-mail.bouton></td>
            @endif
            @if (! empty($data['phone']))
                <td style="padding:0 0 10px 0;"><x-mail.bouton :href="\App\Showcase\Telephone::lien($data['phone'])" :plein="false">Appeler</x-mail.bouton></td>
            @endif
        </tr>
    </table>
    <p style="margin:6px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:20px;"><a href="{{ route('admin.demandes.index') }}" style="color:#C2540A;font-weight:bold;">Créer le devis dans l'espace de gestion →</a></p>
</x-mail.cadre>
