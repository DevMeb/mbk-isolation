<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    service: { type: Object, required: true },
});

const icons = {
    thermometer: '🌡️',
    'speaker-wave': '🔊',
    fire: '🔥',
    wrench: '🔧',
};
</script>

<template>
    <Link
        :href="`/services/${service.slug}`"
        class="block rounded-sm border border-l-4 border-neutre-200 border-l-accent-500 bg-white p-6 transition-shadow duration-200 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
    >
        <span class="text-3xl" aria-hidden="true">{{ icons[service.icon] ?? '🛠️' }}</span>
        <h3 class="mt-4 text-lg font-semibold text-marine-900">{{ service.title }}</h3>
        <p class="mt-2 text-sm text-neutre-600">{{ service.summary }}</p>
    </Link>
</template>
