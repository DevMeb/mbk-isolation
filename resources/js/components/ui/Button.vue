<script setup>
defineProps({
    variant: { type: String, default: 'primary' },
    size: { type: String, default: 'md' },
    type: { type: String, default: 'button' },
    disabled: { type: Boolean, default: false },
    loading: { type: Boolean, default: false },
});

const variants = {
    primary: 'bg-accent-600 text-white hover:bg-accent-700 focus-visible:outline-accent-600',
    secondary: 'bg-neutre-100 text-marine-900 hover:bg-neutre-200 focus-visible:outline-neutre-400',
    ghost: 'bg-transparent text-accent-700 hover:bg-accent-50 focus-visible:outline-accent-600',
    danger: 'bg-red-600 text-white hover:bg-red-700 focus-visible:outline-red-600',
};

const sizes = {
    sm: 'px-3 py-1.5 text-sm',
    md: 'px-4 py-2 text-base',
    lg: 'px-6 py-3 text-lg',
};
</script>

<template>
    <button
        :type="type"
        :disabled="disabled || loading"
        :aria-busy="loading"
        class="inline-flex items-center justify-center rounded-md font-medium transition-colors duration-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
        :class="[variants[variant], sizes[size]]"
    >
        <span v-if="loading" class="mr-2 inline-block size-4 animate-spin rounded-full border-2 border-current border-t-transparent" aria-hidden="true"></span>
        <slot />
    </button>
</template>
