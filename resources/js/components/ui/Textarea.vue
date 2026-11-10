<script setup>
import { useId } from 'vue';

defineOptions({ inheritAttrs: false });

defineProps({
    modelValue: { type: String, default: '' },
    label: { type: String, required: true },
    error: { type: String, default: null },
    // Texte d'aide sous le champ (exemple, conseil), relié au champ pour les lecteurs d'écran
    hint: { type: String, default: null },
    required: { type: Boolean, default: false },
    rows: { type: Number, default: 5 },
});

defineEmits(['update:modelValue']);

const errorId = useId();
const hintId = useId();
</script>

<template>
    <label class="block">
        <span class="text-sm font-medium text-neutre-700">{{ label }}<span v-if="required" class="text-red-600" aria-hidden="true"> *</span></span>
        <textarea
            :value="modelValue"
            v-bind="$attrs"
            :required="required"
            :rows="rows"
            class="mt-1 block w-full rounded-sm border px-3 py-2 text-marine-900 shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-accent-600"
            :class="error ? 'border-red-400' : 'border-neutre-500'"
            :aria-invalid="!!error"
            :aria-describedby="[hint ? hintId : null, error ? errorId : null].filter(Boolean).join(' ') || undefined"
            @input="$emit('update:modelValue', $event.target.value)"
        ></textarea>
        <span v-if="hint" :id="hintId" class="mt-1 block text-sm text-neutre-600">{{ hint }}</span>
        <span v-if="error" :id="errorId" class="mt-1 block text-sm font-semibold text-red-700">{{ error }}</span>
    </label>
</template>
