<script setup>
import { onMounted, ref, useId } from 'vue';
import Button from '@/components/ui/Button.vue';

// Récapitulatif avant l'émission d'un document légal (numéro définitif, non modifiable ensuite).
defineProps({
    titre: { type: String, required: true },
    lignes: { type: Array, required: true }, // [{ libelle, valeur }]
    processing: { type: Boolean, default: false },
});
defineEmits(['confirmer', 'annuler']);

const titreId = useId();
const bouton = ref(null);
onMounted(() => bouton.value?.$el?.focus());
</script>

<template>
    <div role="alertdialog" :aria-labelledby="titreId" class="space-y-3 rounded-sm border-2 border-accent-600 bg-accent-50 p-4">
        <h3 :id="titreId" class="font-semibold">{{ titre }}</h3>
        <dl class="space-y-1 text-sm">
            <div v-for="l in lignes" :key="l.libelle" class="flex justify-between gap-4">
                <dt>{{ l.libelle }}</dt>
                <dd class="text-right font-semibold">{{ l.valeur }}</dd>
            </div>
        </dl>
        <p class="text-sm text-neutre-700">Le numéro sera attribué définitivement : le document ne pourra plus être modifié, seulement corrigé par un avoir.</p>
        <div class="flex flex-wrap gap-2">
            <Button ref="bouton" type="button" :loading="processing" @click="$emit('confirmer')">Émettre définitivement</Button>
            <Button type="button" variant="secondary" :disabled="processing" @click="$emit('annuler')">Annuler</Button>
        </div>
    </div>
</template>
