<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import PageBanner from '@/components/brand/PageBanner.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';

// Mentions légales (LCEN, art. 6). Éditeur : le gérant en nom propre tant que la société
// n'est pas immatriculée, puis la société dès que son SIRET est renseigné (voir LegalController).
const props = defineProps({
    editeur: { type: Object, required: true },
    directeur: { type: String, required: true },
    hebergeur: { type: Object, required: true },
});

const company = computed(() => usePage().props.company ?? {});
// Un champ vide se voit avant la mise en ligne au lieu de disparaître
const ou = (v) => v || '[à compléter]';
const lien = 'font-semibold text-marine-800 underline underline-offset-2 hover:text-accent-700';
</script>

<template>
    <PublicLayout title="Mentions légales — MBK ISOLATION">
        <PageBanner title="Mentions légales" />
        <article class="mx-auto max-w-3xl px-4 py-14 leading-relaxed text-neutre-700 md:py-16">
            <h2 class="font-display text-2xl font-bold italic text-marine-900">Éditeur du site</h2>
            <p v-if="props.editeur.type === 'societe'" class="mt-3">
                {{ props.editeur.nom }}, {{ ou(props.editeur.forme) }}<span v-if="props.editeur.capital"> au capital de {{ props.editeur.capital }}</span>.<br>
                Siège social : {{ ou(props.editeur.adresse) }}<br>
                SIRET : {{ props.editeur.siret }}<span v-if="props.editeur.rcs">, {{ props.editeur.rcs }}</span><br>
                <template v-if="props.editeur.tva">N° de TVA intracommunautaire : {{ props.editeur.tva }}<br></template>
            </p>
            <p v-else class="mt-3">
                Ce site présente l'activité MBK ISOLATION, entreprise en cours de création.
                Il est édité par {{ props.editeur.nom }}, à titre personnel.<br>
                Adresse : {{ ou(props.editeur.adresse) }}
            </p>
            <p class="mt-3">
                E-mail : <a v-if="company.email" :href="`mailto:${company.email}`" :class="lien">{{ company.email }}</a><span v-else>[à compléter]</span><br>
                Téléphone : <a v-if="company.phone" :href="company.phone_href" :class="lien">{{ company.phone }}</a><span v-else>[à compléter]</span>
            </p>
            <p class="mt-3">Directeur de la publication : {{ props.directeur }}</p>

            <h2 class="mt-10 font-display text-2xl font-bold italic text-marine-900">Hébergeur</h2>
            <p class="mt-3">
                {{ props.hebergeur.nom }}<br>
                {{ props.hebergeur.adresse }}<br>
                Téléphone : {{ props.hebergeur.telephone }}
            </p>

            <h2 class="mt-10 font-display text-2xl font-bold italic text-marine-900">Propriété intellectuelle</h2>
            <p class="mt-3">
                Les textes, le logo et les illustrations de ce site appartiennent à MBK ISOLATION ; leur reproduction
                sans autorisation est interdite. Les photographies d'illustration sont publiées sous licence libre :
                chacune indique son auteur et sa licence, avec un lien vers l'original.
            </p>
            <p class="mt-3">Carte de l'Île-de-France : IGN Admin Express, licence ouverte Etalab.</p>

            <h2 class="mt-10 font-display text-2xl font-bold italic text-marine-900">Données personnelles</h2>
            <p class="mt-3">
                L'usage des informations envoyées par le formulaire de devis est décrit dans la
                <Link href="/confidentialite" :class="lien">politique de confidentialité</Link>.
            </p>
        </article>
    </PublicLayout>
</template>
