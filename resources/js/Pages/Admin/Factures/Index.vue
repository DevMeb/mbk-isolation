<script setup>
import { Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import StatutBadge from '@/components/admin/StatutBadge.vue';
import { euros } from '@/utils/montants';

const props = defineProps({
    factures: { type: Array, required: true },
    filtres: { type: Object, required: true },
    statuts: { type: Array, required: true },
    clients: { type: Array, required: true },
});

const filtre = reactive({ statut: props.filtres.statut ?? '', client: props.filtres.client ?? '' });
function filtrer() {
    const params = Object.fromEntries(Object.entries(filtre).filter(([, v]) => v !== ''));
    router.get('/admin/factures', params, { preserveState: true, preserveScroll: true, replace: true });
}

const date = (iso) => new Date(iso).toLocaleDateString('fr-FR');
const champ = 'mt-1 block w-full rounded-sm border border-neutre-500 bg-white px-3 py-2 text-marine-900 shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-accent-600';
</script>

<template>
    <AdminLayout title="Factures">
        <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:max-w-2xl">
            <label class="block">
                <span class="text-sm font-medium text-neutre-700">Statut</span>
                <select v-model="filtre.statut" name="statut" :class="champ" @change="filtrer">
                    <option value="">Tous</option>
                    <option v-for="s in statuts" :key="s.valeur" :value="s.valeur">{{ s.libelle }}</option>
                </select>
            </label>
            <label class="block">
                <span class="text-sm font-medium text-neutre-700">Client</span>
                <select v-model="filtre.client" name="client" :class="champ" @change="filtrer">
                    <option value="">Tous</option>
                    <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.nom }}</option>
                </select>
            </label>
        </div>

        <p v-if="factures.length === 0" class="rounded-sm border border-dashed border-neutre-300 bg-white px-6 py-12 text-center text-neutre-700">
            {{ filtres.statut || filtres.client ? 'Aucune facture ne correspond à ces filtres.' : "Aucune facture pour l'instant. Les factures se créent depuis un devis accepté." }}
        </p>
        <ul v-else class="divide-y divide-neutre-200 rounded-sm border border-neutre-200 bg-white">
            <li v-for="f in factures" :key="f.id">
                <Link
                    :href="`/admin/factures/${f.id}`"
                    class="grid grid-cols-[1fr_auto] gap-x-4 gap-y-1 px-4 py-4 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-600"
                >
                    <span class="font-semibold">{{ f.numero }} · {{ f.client }}</span>
                    <span class="text-right font-semibold">{{ euros(f.net_a_payer_centimes) }}</span>
                    <span class="text-sm text-neutre-600">{{ f.type_libelle }} du {{ date(f.date_emission) }}, échéance {{ date(f.echeance) }}</span>
                    <span class="text-right"><StatutBadge :statut="f.statut" :libelle="f.statut_libelle" /></span>
                </Link>
            </li>
        </ul>
    </AdminLayout>
</template>
