<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import BoutonLien from '@/components/admin/BoutonLien.vue';
import { euros } from '@/utils/montants';

defineProps({
    items: { type: Array, required: true },
});
</script>

<template>
    <AdminLayout title="Catalogue de prestations">
        <template #actions>
            <BoutonLien href="/admin/catalogue/create">Nouvelle prestation</BoutonLien>
        </template>
        <p class="mb-4 text-sm text-neutre-600">Ces prestations s'ajoutent en un geste à un devis, avec leur texte et leur prix habituels.</p>
        <ul class="divide-y divide-neutre-200 rounded-sm border border-neutre-200 bg-white">
            <li v-for="item in items" :key="item.id">
                <Link
                    :href="`/admin/catalogue/${item.id}/edit`"
                    class="flex flex-wrap items-center justify-between gap-2 px-4 py-4 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-600"
                    :class="{ 'opacity-60': !item.actif }"
                >
                    <span class="font-semibold">{{ item.designation }}</span>
                    <span class="text-sm text-neutre-700">
                        {{ item.prix_unitaire_centimes === null ? 'Prix à saisir' : `${euros(item.prix_unitaire_centimes)} / ${item.unite}` }}
                    </span>
                </Link>
            </li>
        </ul>
    </AdminLayout>
</template>
