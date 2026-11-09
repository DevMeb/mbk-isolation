<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import BoutonLien from '@/components/admin/BoutonLien.vue';
import StatutBadge from '@/components/admin/StatutBadge.vue';
import { euros } from '@/utils/montants';

defineProps({
    chiffres: { type: Object, required: true },
    a_encaisser: { type: Array, required: true },
    devis_en_attente: { type: Array, required: true },
});

const date = (iso) => new Date(iso).toLocaleDateString('fr-FR');
</script>

<template>
    <AdminLayout title="Tableau de bord">
        <template #actions>
            <BoutonLien href="/admin/devis/create">Nouveau devis</BoutonLien>
        </template>

        <div class="space-y-8">
            <dl class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                <div class="col-span-2 rounded-sm bg-marine-900 p-4 text-white lg:col-span-1">
                    <dt class="text-sm text-marine-100">Reste à encaisser</dt>
                    <dd class="mt-1 text-2xl font-bold">{{ euros(chiffres.reste_a_encaisser_centimes) }}</dd>
                    <dd v-if="chiffres.retenues_a_encaisser_centimes" class="mt-1 text-sm text-marine-100">+ {{ euros(chiffres.retenues_a_encaisser_centimes) }} de retenues de garantie</dd>
                </div>
                <Link href="/admin/factures?statut=en_retard" class="rounded-sm border border-neutre-200 bg-white p-4 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600">
                    <dt class="text-sm text-neutre-600">Factures en retard</dt>
                    <dd class="mt-1 text-2xl font-bold" :class="chiffres.factures_en_retard ? 'text-red-700' : 'text-marine-900'">{{ chiffres.factures_en_retard }}</dd>
                </Link>
                <Link href="/admin/factures?statut=a_envoyer" class="rounded-sm border border-neutre-200 bg-white p-4 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600">
                    <dt class="text-sm text-neutre-600">Factures à envoyer</dt>
                    <dd class="mt-1 text-2xl font-bold text-marine-900">{{ chiffres.factures_a_envoyer }}</dd>
                </Link>
                <Link href="/admin/devis" class="col-span-2 rounded-sm border border-neutre-200 bg-white p-4 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 lg:col-span-1">
                    <dt class="text-sm text-neutre-600">Devis en attente de réponse</dt>
                    <dd class="mt-1 text-2xl font-bold text-marine-900">{{ chiffres.devis_en_attente }}</dd>
                </Link>
            </dl>

            <section>
                <h2 class="text-lg font-bold">À encaisser</h2>
                <p v-if="a_encaisser.length === 0" class="mt-2 text-neutre-700">Rien à encaisser pour l'instant.</p>
                <ul v-else class="mt-3 divide-y divide-neutre-200 rounded-sm border border-neutre-200 bg-white">
                    <li v-for="f in a_encaisser" :key="f.id">
                        <Link :href="`/admin/factures/${f.id}`" class="grid grid-cols-[1fr_auto] items-center gap-x-4 gap-y-1 px-4 py-3 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-600">
                            <span class="font-semibold">{{ f.numero }} · {{ f.client }}</span>
                            <span class="text-right font-semibold">{{ euros(f.reste_a_encaisser_centimes) }}</span>
                            <span class="text-sm text-neutre-600">échéance {{ date(f.echeance) }}</span>
                            <span class="text-right"><StatutBadge :statut="f.statut" :libelle="f.statut_libelle" /></span>
                        </Link>
                    </li>
                </ul>
            </section>

            <section>
                <h2 class="text-lg font-bold">Devis en attente de réponse</h2>
                <p v-if="devis_en_attente.length === 0" class="mt-2 text-neutre-700">Aucun devis envoyé sans réponse.</p>
                <ul v-else class="mt-3 divide-y divide-neutre-200 rounded-sm border border-neutre-200 bg-white">
                    <li v-for="d in devis_en_attente" :key="d.id">
                        <Link :href="`/admin/devis/${d.id}`" class="grid grid-cols-[1fr_auto] gap-x-4 gap-y-1 px-4 py-3 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-600">
                            <span class="font-semibold">{{ d.numero }} · {{ d.client }}</span>
                            <span class="text-right font-semibold">{{ euros(d.total_ht_centimes) }} HT</span>
                            <span v-if="d.envoye_le" class="text-sm text-neutre-600">envoyé le {{ date(d.envoye_le) }}</span>
                        </Link>
                    </li>
                </ul>
            </section>
        </div>
    </AdminLayout>
</template>
