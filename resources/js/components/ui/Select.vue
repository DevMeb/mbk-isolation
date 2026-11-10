<script setup>
import { useId } from 'vue';

defineOptions({ inheritAttrs: false });

defineProps({
    modelValue: { type: [String, Number], default: '' },
    label: { type: String, required: true },
    options: { type: Array, required: true },
    error: { type: String, default: null },
    required: { type: Boolean, default: false },
});

defineEmits(['update:modelValue']);

const errorId = useId();
</script>

<template>
    <label class="block">
        <span class="text-sm font-medium text-neutre-700">{{ label }}<span v-if="required" class="text-red-600" aria-hidden="true"> *</span></span>
        <select
            :value="modelValue"
            v-bind="$attrs"
            :required="required"
            class="mt-1 block w-full rounded-sm border px-3 py-2 text-marine-900 shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-accent-600"
            :class="error ? 'border-red-400' : 'border-neutre-500'"
            :aria-invalid="!!error"
            :aria-describedby="error ? errorId : undefined"
            @change="$emit('update:modelValue', $event.target.value)"
        >
            <option value="" disabled>Sélectionner…</option>
            <option v-for="option in options" :key="option.value" :value="option.value">
                {{ option.label }}
            </option>
        </select>
        <span v-if="error" :id="errorId" class="mt-1 block text-sm font-semibold text-red-700">{{ error }}</span>
    </label>
</template>
