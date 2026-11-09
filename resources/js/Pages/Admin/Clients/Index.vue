<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import BoutonLien from '@/components/admin/BoutonLien.vue';

defineProps({
    clients: { type: Array, required: true },
});
</script>

<template>
    <AdminLayout title="Clients">
        <template #actions>
            <BoutonLien href="/admin/clients/create">Nouveau client</BoutonLien>
        </template>

        <p v-if="clients.length === 0" class="rounded-sm border border-dashed border-neutre-300 bg-white px-6 py-12 text-center text-neutre-700">
            Aucun client pour l'instant. Ajoutez votre premier client pour préparer un devis.
        </p>

        <ul v-else class="divide-y divide-neutre-200 rounded-sm border border-neutre-200 bg-white">
            <li v-for="client in clients" :key="client.id">
                <Link
                    :href="`/admin/clients/${client.id}/edit`"
                    class="flex flex-wrap items-center justify-between gap-2 px-4 py-4 hover:bg-neutre-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-600"
                >
                    <span>
                        <span class="block font-semibold">{{ client.nom }}</span>
                        <span class="block text-sm text-neutre-600">{{ [client.code_postal, client.ville].filter(Boolean).join(' ') }}</span>
                    </span>
                    <span v-if="client.sous_traitance" class="rounded-sm bg-marine-50 px-2 py-1 text-xs font-semibold text-marine-800">Sous-traitance</span>
                </Link>
            </li>
        </ul>
    </AdminLayout>
</template>
