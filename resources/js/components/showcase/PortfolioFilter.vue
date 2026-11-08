<script setup>
import { router } from '@inertiajs/vue3';

const props = defineProps({
    services: { type: Array, required: true },
    filters: { type: Object, required: true },
});

const sectors = [
    { value: '', label: 'Tous les secteurs' },
    { value: 'particulier', label: 'Particulier' },
    { value: 'professionnel', label: 'Professionnel' },
    { value: 'industriel', label: 'Industriel' },
    { value: 'collectivite', label: 'Collectivité' },
];

function applyFilter(key, value) {
    router.get('/realisations', { ...props.filters, [key]: value || undefined }, {
        preserveState: true,
        replace: true,
    });
}
</script>

<template>
    <div class="flex flex-wrap gap-4">
        <label>
            <span class="sr-only">Filtrer par service</span>
            <select
                :value="filters.service_id ?? ''"
                class="rounded-md border border-secondary-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors duration-150"
                @change="applyFilter('service_id', $event.target.value)"
            >
                <option value="">Tous les services</option>
                <option v-for="service in services" :key="service.id" :value="service.id">
                    {{ service.title }}
                </option>
            </select>
        </label>

        <label>
            <span class="sr-only">Filtrer par secteur</span>
            <select
                :value="filters.sector ?? ''"
                class="rounded-md border border-secondary-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors duration-150"
                @change="applyFilter('sector', $event.target.value)"
            >
                <option v-for="sector in sectors" :key="sector.value" :value="sector.value">
                    {{ sector.label }}
                </option>
            </select>
        </label>
    </div>
</template>
