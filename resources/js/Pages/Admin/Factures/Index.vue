<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { euros } from '@/utils/montants';

defineProps({
    factures: { type: Array, required: true },
});

const date = (iso) => new Date(iso).toLocaleDateString('fr-FR');
</script>

<template>
    <AdminLayout title="Factures">
        <p v-if="factures.length === 0" class="rounded-sm border border-dashed border-neutre-300 bg-white px-6 py-12 text-center text-neutre-700">
            Aucune facture pour l'instant. Les factures se créent depuis un devis accepté.
        </p>
        <ul v-else class="divide-y divide-neutre-200 rounded-sm border border-neutre-200 bg-white">
            <li v-for="f in factures" :key="f.id">
                <Link
                    :href="`/admin/factures/${f.id}`"
                    class="grid grid-cols-[1fr_auto] gap-x-4 gap-y-1 px-4 py-4 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-600"
                >
                    <span class="font-semibold">{{ f.numero }} · {{ f.client }}</span>
                    <span class="text-right font-semibold">{{ euros(f.net_a_payer_centimes) }}</span>
                    <span class="text-sm text-neutre-600">{{ f.type_libelle }} du {{ date(f.date_emission) }}</span>
                    <span class="text-right text-sm text-neutre-600">échéance {{ date(f.echeance) }}</span>
                </Link>
            </li>
        </ul>
    </AdminLayout>
</template>
