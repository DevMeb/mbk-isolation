<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import Button from '@/components/ui/Button.vue';

defineProps({
    demandes: { type: Array, required: true },
});

const enCours = ref(null);
function creerDevis(id) {
    enCours.value = id;
    router.post(`/admin/demandes/${id}/devis`, {}, { onFinish: () => (enCours.value = null) });
}

const date = (iso) => new Date(iso).toLocaleDateString('fr-FR');
</script>

<template>
    <AdminLayout title="Demandes reçues">
        <p class="mb-4 text-sm text-neutre-600">Demandes envoyées par le formulaire du site, conservées 12 mois.</p>

        <p v-if="demandes.length === 0" class="rounded-sm border border-dashed border-neutre-300 bg-white px-6 py-12 text-center text-neutre-700">
            Aucune demande reçue pour l'instant.
        </p>
        <ul v-else class="space-y-3">
            <li v-for="d in demandes" :key="d.id" class="rounded-sm border border-neutre-200 bg-white p-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <strong>{{ d.nom }}<span v-if="d.entreprise" class="font-normal text-neutre-600"> — {{ d.entreprise }}</span></strong>
                    <span class="text-sm text-neutre-600">reçue le {{ date(d.recue_le) }}</span>
                </div>
                <p class="mt-1 text-sm text-neutre-700">
                    {{ d.type_client }} · {{ d.service ?? 'service non précisé' }} · {{ d.localisation }}
                </p>
                <p class="mt-1 text-sm">
                    <a :href="`mailto:${d.email}`" class="text-accent-700 underline">{{ d.email }}</a>
                    · <a :href="`tel:${d.telephone}`" class="text-accent-700 underline">{{ d.telephone }}</a>
                </p>
                <p class="mt-3 whitespace-pre-line text-sm text-neutre-700">{{ d.message }}</p>
                <div class="mt-4">
                    <Link v-if="d.devis" :href="`/admin/devis/${d.devis.id}`" class="font-semibold text-accent-700 underline">Voir le devis {{ d.devis.numero }}</Link>
                    <Button v-else size="sm" :loading="enCours === d.id" @click="creerDevis(d.id)">Créer le brouillon de devis</Button>
                </div>
            </li>
        </ul>
    </AdminLayout>
</template>
