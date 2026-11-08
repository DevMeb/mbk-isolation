<script setup>
import PublicLayout from '@/layouts/PublicLayout.vue';
import ServiceCard from '@/components/showcase/ServiceCard.vue';

defineProps({
    services: { type: Array, required: true },
});
</script>

<template>
    <PublicLayout title="Nos services — MBK ISOLATION">
        <section class="mx-auto max-w-6xl px-4 py-16">
            <h1 class="text-3xl font-bold text-secondary-900">Nos services</h1>
            <div class="mt-8 grid gap-6 sm:grid-cols-2">
                <ServiceCard v-for="service in services" :key="service.id" :service="service" />
            </div>
        </section>
    </PublicLayout>
</template>
