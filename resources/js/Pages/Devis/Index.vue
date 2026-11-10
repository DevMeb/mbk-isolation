<script setup>
import PageBanner from '@/components/brand/PageBanner.vue';
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import PublicLayout from '@/layouts/PublicLayout.vue';
import UiInput from '@/components/ui/Input.vue';
import UiSelect from '@/components/ui/Select.vue';
import UiTextarea from '@/components/ui/Textarea.vue';
import UiButton from '@/components/ui/Button.vue';
import Toast from '@/components/ui/Toast.vue';
import { useQuoteForm } from '@/composables/useQuoteForm';

const props = defineProps({
    services: { type: Array, required: true },
    // Service déjà choisi quand on arrive depuis la page d'un service
    serviceChoisi: { type: Number, default: null },
});

const page = usePage();
const successMessage = computed(() => page.props.flash?.success ?? null);
const showToast = ref(!!successMessage.value);
const toastKey = ref(0);

const { form, submit } = useQuoteForm({
    serviceId: props.serviceChoisi,
    onSuccess: () => {
        toastKey.value++;
        showToast.value = true;
    },
});

const clientTypes = [
    { value: 'particulier', label: 'Particulier' },
    { value: 'professionnel', label: 'Professionnel du BTP' },
    { value: 'industriel', label: 'Industriel / tertiaire' },
    { value: 'collectivite', label: 'Collectivité' },
];

const serviceOptions = computed(() =>
    props.services.map((service) => ({ value: service.id, label: service.title }))
);
</script>

<template>
    <PublicLayout title="Demande de devis — MBK ISOLATION">
        <Toast v-if="showToast && successMessage" :key="toastKey" :message="successMessage" @dismiss="showToast = false" />

        <PageBanner title="Demander un devis" intro="Décrivez votre projet : nous vous répondons sous 48 h." />
        <section class="mx-auto max-w-2xl px-4 py-16">
            <form class="space-y-6" @submit.prevent="submit">
                <UiInput v-model="form.name" name="name" autocomplete="name" label="Nom complet" :error="form.errors.name" required />
                <UiInput v-model="form.email" name="email" autocomplete="email" type="email" label="Email" :error="form.errors.email" required />
                <UiInput v-model="form.phone" name="phone" autocomplete="tel" type="tel" label="Téléphone" :error="form.errors.phone" required />
                <UiSelect
                    v-model="form.client_type"
                    name="client_type"
                    label="Vous êtes"
                    :options="clientTypes"
                    :error="form.errors.client_type"
                    required
                />
                <UiSelect
                    v-model="form.service_id"
                    name="service_id"
                    label="Service concerné"
                    :options="serviceOptions"
                    :error="form.errors.service_id"
                    required
                />
                <UiInput v-model="form.location" name="location" autocomplete="address-level2" label="Localisation du projet" :error="form.errors.location" required />
                <UiTextarea v-model="form.message" name="message" label="Décrivez votre besoin" :error="form.errors.message" required />
                <UiButton type="submit" :loading="form.processing">
                    {{ form.processing ? 'Envoi en cours…' : 'Envoyer ma demande' }}
                </UiButton>
            </form>
        </section>
    </PublicLayout>
</template>
