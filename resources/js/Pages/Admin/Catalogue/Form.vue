<script setup>
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import Button from '@/components/ui/Button.vue';
import Input from '@/components/ui/Input.vue';
import Textarea from '@/components/ui/Textarea.vue';
import { saisieEuros } from '@/utils/montants';

const props = defineProps({
    item: { type: Object, default: null },
});

const form = useForm({
    designation: props.item?.designation ?? '',
    description: props.item?.description ?? '',
    unite: props.item?.unite ?? 'm²',
    prix_unitaire: saisieEuros(props.item?.prix_unitaire_centimes),
    ordre: props.item?.ordre ?? 0,
    actif: props.item?.actif ?? true,
});

function enregistrer() {
    if (props.item) {
        form.put(`/admin/catalogue/${props.item.id}`);
    } else {
        form.post('/admin/catalogue');
    }
}
</script>

<template>
    <AdminLayout :title="item ? item.designation : 'Nouvelle prestation'">
        <form class="max-w-xl space-y-5" novalidate @submit.prevent="enregistrer">
            <Input v-model="form.designation" label="Désignation" name="designation" required :error="form.errors.designation" />
            <Textarea v-model="form.description" label="Texte standard (sous la désignation sur le devis)" name="description" :rows="3" :error="form.errors.description" />
            <div class="grid grid-cols-2 gap-4">
                <Input v-model="form.unite" label="Unité" name="unite" required :error="form.errors.unite" />
                <Input v-model="form.prix_unitaire" label="Prix HT habituel (€)" name="prix_unitaire" inputmode="decimal" :error="form.errors.prix_unitaire" />
            </div>
            <label class="flex items-center gap-3">
                <input v-model="form.actif" type="checkbox" name="actif" class="size-5 rounded-sm border-neutre-500 accent-accent-600 focus:ring-accent-600">
                Proposée dans les devis
            </label>
            <Button type="submit" :loading="form.processing">Enregistrer</Button>
        </form>
    </AdminLayout>
</template>
