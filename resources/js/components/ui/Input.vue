<script setup>
import { useId } from 'vue';

defineOptions({ inheritAttrs: false });

defineProps({
    modelValue: { type: String, default: '' },
    label: { type: String, required: true },
    type: { type: String, default: 'text' },
    error: { type: String, default: null },
    required: { type: Boolean, default: false },
});

defineEmits(['update:modelValue']);

const errorId = useId();
</script>

<template>
    <label class="block">
        <span class="text-sm font-medium text-secondary-700">{{ label }}<span v-if="required" class="text-red-600" aria-hidden="true"> *</span></span>
        <input
            :type="type"
            :value="modelValue"
            v-bind="$attrs"
            :required="required"
            class="mt-1 block w-full rounded-md border px-3 py-2 text-secondary-900 shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary-500"
            :class="error ? 'border-red-400' : 'border-secondary-300'"
            :aria-invalid="!!error"
            :aria-describedby="error ? errorId : undefined"
            @input="$emit('update:modelValue', $event.target.value)"
        >
        <span v-if="error" :id="errorId" class="mt-1 block text-sm text-red-600">{{ error }}</span>
    </label>
</template>
