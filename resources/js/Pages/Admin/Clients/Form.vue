<script setup>
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';

const props = defineProps({
    client: { type: Object, default: null },
});

const form = useForm({
    nom: props.client?.nom ?? '',
    adresse: props.client?.adresse ?? '',
    code_postal: props.client?.code_postal ?? '',
    ville: props.client?.ville ?? '',
    siren: props.client?.siren ?? '',
    tva_intracom: props.client?.tva_intracom ?? '',
    email: props.client?.email ?? '',
    telephone: props.client?.telephone ?? '',
    sous_traitance: props.client?.sous_traitance ?? false,
});

function enregistrer() {
    if (props.client) {
        form.put(`/admin/clients/${props.client.id}`);
    } else {
        form.post('/admin/clients');
    }
}
</script>

<template>
    <AdminLayout :title="client ? client.nom : 'Nouveau client'">
        <form class="max-w-xl space-y-5" novalidate @submit.prevent="enregistrer">
            <Input v-model="form.nom" label="Nom ou raison sociale" name="nom" required :error="form.errors.nom" />
            <Input v-model="form.adresse" label="Adresse" name="adresse" autocomplete="street-address" :error="form.errors.adresse" />
            <div class="grid grid-cols-[8rem_1fr] gap-4">
                <Input v-model="form.code_postal" label="Code postal" name="code_postal" inputmode="numeric" autocomplete="postal-code" required :error="form.errors.code_postal" />
                <Input v-model="form.ville" label="Ville" name="ville" autocomplete="address-level2" :error="form.errors.ville" />
            </div>
            <Input v-model="form.siren" label="SIREN" name="siren" inputmode="numeric" :error="form.errors.siren" />
            <Input v-model="form.tva_intracom" label="N° de TVA intracommunautaire" name="tva_intracom" autocapitalize="characters" :error="form.errors.tva_intracom" />
            <Input v-model="form.email" label="Adresse e-mail" type="email" name="email" :error="form.errors.email" />
            <Input v-model="form.telephone" label="Téléphone" type="tel" name="telephone" :error="form.errors.telephone" />
            <label class="flex items-start gap-3 rounded-sm border border-neutre-200 bg-white p-4">
                <input v-model="form.sous_traitance" type="checkbox" name="sous_traitance" class="mt-1 size-5 rounded-sm border-neutre-500 accent-accent-600 focus:ring-accent-600">
                <span>
                    <span class="block font-semibold">Donneur d'ordre en sous-traitance</span>
                    <span class="block text-sm text-neutre-600">L'autoliquidation de la TVA sera proposée par défaut sur ses devis.</span>
                </span>
            </label>
            <Button type="submit" :loading="form.processing">Enregistrer</Button>
        </form>
    </AdminLayout>
</template>
