<?php

namespace App\Billing;

/** Statut de suivi d'une facture, calculé (jamais stocké) à partir de l'envoi, des paiements et des avoirs. */
enum StatutFacture: string
{
    case AEnvoyer = 'a_envoyer';
    case Envoyee = 'envoyee';
    case EnRetard = 'en_retard';
    case Payee = 'payee';
    case Annulee = 'annulee';

    public function libelle(): string
    {
        return match ($this) {
            self::AEnvoyer => 'À envoyer',
            self::Envoyee => 'Envoyée',
            self::EnRetard => 'En retard',
            self::Payee => 'Payée',
            self::Annulee => 'Annulée par avoir',
        };
    }
}
