<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const company = computed(() => usePage().props.company ?? {});
const phoneHref = computed(() => `tel:${(company.value.phone ?? '').replace(/[^\d+]/g, '')}`);

const linkClass = 'rounded-sm underline-offset-2 transition-colors duration-150 hover:text-secondary-900 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-600';
</script>

<template>
    <footer class="border-t border-secondary-200 bg-secondary-50">
        <div class="mx-auto max-w-6xl px-4 py-10 text-sm text-secondary-600">
            <p class="font-semibold text-secondary-900">MBK ISOLATION</p>
            <p class="mt-2">Calorifuge aéraulique — intervention sur toute la France.</p>
            <ul class="mt-4 space-y-1">
                <li v-if="company.area">{{ company.area }}</li>
                <li v-if="company.email"><a :href="`mailto:${company.email}`" :class="linkClass">{{ company.email }}</a></li>
                <li v-if="company.phone"><a :href="phoneHref" :class="linkClass">{{ company.phone }}</a></li>
            </ul>
            <p class="mt-4">&copy; {{ new Date().getFullYear() }} MBK ISOLATION. Tous droits réservés.</p>
        </div>
    </footer>
</template>
