<script setup>
import { onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    message: { type: String, required: true },
    duration: { type: Number, default: 5000 },
});

const emit = defineEmits(['dismiss']);

let timer;

onMounted(() => {
    timer = setTimeout(() => emit('dismiss'), props.duration);
});

onBeforeUnmount(() => clearTimeout(timer));
</script>

<template>
    <div
        role="status"
        class="fixed inset-x-4 bottom-4 z-50 flex items-center justify-between rounded-sm border-l-4 border-accent-500 bg-marine-900 px-4 py-3 text-white shadow-lg sm:inset-x-auto sm:right-6 sm:bottom-6 sm:max-w-md"
    >
        {{ message }}
        <button type="button" class="ml-3 rounded-sm text-white/80 transition-colors duration-150 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Fermer" @click="emit('dismiss')"><span aria-hidden="true">×</span></button>
    </div>
</template>
