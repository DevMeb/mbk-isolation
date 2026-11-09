<script setup>
import { Link } from '@inertiajs/vue3';
import ServiceImage from '@/components/showcase/ServiceImage.vue';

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
        class="group block overflow-hidden rounded-sm border border-neutre-200 bg-white transition-shadow duration-200 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-600 focus-visible:ring-offset-2"
    >
        <div class="overflow-hidden bg-marine-50">
            <ServiceImage :image="service.image" class="transition-transform duration-300 group-hover:scale-[1.03]" />
        </div>
        <div class="border-l-4 border-l-accent-500 p-6">
            <span class="text-3xl" aria-hidden="true">{{ icons[service.icon] ?? '🛠️' }}</span>
            <h3 class="mt-4 text-lg font-semibold text-marine-900">{{ service.title }}</h3>
            <p class="mt-2 text-sm text-neutre-600">{{ service.summary }}</p>
        </div>
    </Link>
</template>
