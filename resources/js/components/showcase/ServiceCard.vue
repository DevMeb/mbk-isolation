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
        class="block rounded-lg border border-secondary-200 p-6 transition-shadow duration-200 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-600 focus-visible:ring-offset-2"
    >
        <span class="text-3xl" aria-hidden="true">{{ icons[service.icon] ?? '🛠️' }}</span>
        <h3 class="mt-4 text-lg font-semibold text-secondary-900">{{ service.title }}</h3>
        <p class="mt-2 text-sm text-secondary-600">{{ service.summary }}</p>
    </Link>
</template>
