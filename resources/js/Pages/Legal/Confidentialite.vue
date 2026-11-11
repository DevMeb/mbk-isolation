<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import PageBanner from '@/components/brand/PageBanner.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';

// Politique de confidentialité (RGPD). Ne décrit que ce que le site fait réellement :
// formulaire de devis, e-mail de notification, cookies techniques, pas de mesure d'audience.
defineProps({
    responsable: { type: String, required: true },
    conservationMois: { type: Number, required: true },
    enNomPropre: { type: Boolean, required: true },
});

const company = computed(() => usePage().props.company ?? {});
const mesureAudience = computed(() => usePage().props.analytics?.enabled === true);
const lien = 'font-semibold text-marine-800 underline underline-offset-2 hover:text-accent-700';
</script>

<template>
    <PublicLayout title="Politique de confidentialité — MBK ISOLATION">
        <PageBanner title="Politique de confidentialité" />
        <article class="mx-auto max-w-3xl px-4 py-14 leading-relaxed text-neutre-700 md:py-16">
            <h2 class="font-display text-2xl font-bold italic text-marine-900">Responsable du traitement</h2>
            <p class="mt-3">
                {{ responsable }}<template v-if="enNomPropre">, pour MBK ISOLATION</template>. Ses coordonnées figurent dans les
                <Link href="/mentions-legales" :class="lien">mentions légales</Link>.
            </p>

            <h2 class="mt-10 font-display text-2xl font-bold italic text-marine-900">Demandes de devis</h2>
            <p class="mt-3">
                Le formulaire de devis recueille votre nom, votre entreprise (facultatif), votre adresse e-mail,
                votre téléphone, le type de client, le service souhaité, le lieu du chantier et votre message.
                Ces informations servent uniquement à étudier votre demande, à vous recontacter et à établir votre devis :
                c'est la base légale de ce traitement (mesures précontractuelles prises à votre demande).
            </p>
            <p class="mt-3">
                Elles sont enregistrées sur le serveur du site et envoyées par e-mail à MBK ISOLATION.
                Elles ne sont ni vendues, ni louées, ni utilisées pour de la prospection. Seuls l'hébergeur du site
                et de la messagerie (IONOS) y ont accès techniquement, pour le compte de MBK ISOLATION.
            </p>
            <p class="mt-3">
                Les demandes sont supprimées automatiquement du site {{ conservationMois }} mois après leur envoi.
                Si un devis ou une facture vous est adressé, les informations qui y figurent sont conservées 10 ans,
                durée imposée par le Code de commerce pour les pièces comptables.
            </p>

            <h2 class="mt-10 font-display text-2xl font-bold italic text-marine-900">Cookies</h2>
            <p class="mt-3">
                Le site ne dépose que deux cookies techniques : l'un maintient votre session de navigation,
                l'autre protège le formulaire contre les envois frauduleux. Ils sont indispensables au fonctionnement
                du site et ne demandent donc pas votre accord. Aucun cookie publicitaire ni de mesure d'audience :
                les polices de caractères et les images sont servies par le site lui-même, sans service tiers.
            </p>

            <template v-if="mesureAudience">
                <h2 class="mt-10 font-display text-2xl font-bold italic text-marine-900">Mesure d'audience</h2>
                <p class="mt-3">
                    Pour savoir combien de personnes consultent le site et quelles pages les intéressent, nous utilisons
                    Umami, un outil installé sur le même serveur que le site. Il ne dépose aucun cookie et ne conserve pas votre
                    adresse IP : les visites sont comptées de façon anonyme, sans possibilité de vous identifier ni de vous
                    suivre sur d'autres sites. Ces statistiques sont réservées à MBK ISOLATION et ne sont transmises à personne.
                </p>
            </template>

            <h2 class="mt-10 font-display text-2xl font-bold italic text-marine-900">Vos droits</h2>
            <p class="mt-3">
                Vous pouvez demander l'accès à vos données, leur rectification ou leur effacement, vous opposer à leur
                traitement ou en demander la limitation, en écrivant à
                <a v-if="company.email" :href="`mailto:${company.email}`" :class="lien">{{ company.email }}</a><span v-else>[à compléter]</span>.
                Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL
                (<a href="https://www.cnil.fr/fr/plaintes" target="_blank" rel="noopener" :class="lien">cnil.fr</a>).
            </p>
        </article>
    </PublicLayout>
</template>
