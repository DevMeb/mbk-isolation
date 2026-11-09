<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import BoutonLien from '@/components/admin/BoutonLien.vue';
import StatutBadge from '@/components/admin/StatutBadge.vue';
import { euros } from '@/utils/montants';

defineProps({
    devis: { type: Array, required: true },
});

const date = (iso) => new Date(iso).toLocaleDateString('fr-FR');
</script>

<template>
    <AdminLayout title="Devis">
        <template #actions>
            <BoutonLien href="/admin/devis/create">Nouveau devis</BoutonLien>
        </template>

        <p v-if="devis.length === 0" class="rounded-sm border border-dashed border-neutre-300 bg-white px-6 py-12 text-center text-neutre-700">
            Aucun devis pour l'instant. Créez votre premier devis en quelques minutes.
        </p>

        <ul v-else class="divide-y divide-neutre-200 rounded-sm border border-neutre-200 bg-white">
            <li v-for="d in devis" :key="d.id">
                <Link
                    :href="`/admin/devis/${d.id}`"
                    class="grid grid-cols-[1fr_auto] gap-x-4 gap-y-1 px-4 py-4 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-600"
                >
                    <span class="font-semibold">{{ d.numero }} · {{ d.client }}</span>
                    <span class="text-right font-semibold">{{ euros(d.total_ht_centimes) }} HT</span>
                    <span class="text-sm text-neutre-600">{{ date(d.date) }}</span>
                    <span class="text-right"><StatutBadge :statut="d.statut" :libelle="d.statut_libelle" /></span>
                </Link>
            </li>
        </ul>
    </AdminLayout>
</template>
