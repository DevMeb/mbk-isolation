<script setup>
// Pastille de statut d'un devis ou d'une facture.
defineProps({
    statut: { type: String, required: true },
    libelle: { type: String, required: true },
});

const couleurs = {
    brouillon: 'bg-neutre-100 text-neutre-700',
    envoye: 'bg-marine-50 text-marine-800',
    envoyee: 'bg-marine-50 text-marine-800',
    a_envoyer: 'bg-neutre-100 text-neutre-700',
    accepte: 'bg-green-50 text-green-800',
    payee: 'bg-green-50 text-green-800',
    refuse: 'bg-red-50 text-red-800',
    en_retard: 'bg-red-50 text-red-800',
    expire: 'bg-neutre-100 text-neutre-600',
    annulee: 'bg-neutre-100 text-neutre-600',
};
</script>

<template>
    <span class="inline-block rounded-sm px-2 py-1 text-xs font-semibold" :class="couleurs[statut] ?? 'bg-neutre-100 text-neutre-700'">{{ libelle }}</span>
</template>
