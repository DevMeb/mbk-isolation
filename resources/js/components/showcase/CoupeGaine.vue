<script setup>
// Gaine rectangulaire calorifugée vue en coupe : ce que MBK pose, couche par couche.
// Dessin vectoriel aux couleurs de la charte ; les repères 1-2-3 renvoient à la légende.
const couches = [
    { titre: 'La gaine de ventilation', texte: 'Le réseau existant ou neuf, que nous habillons sans en modifier le tracé.' },
    { titre: 'La laine de verre, 25 ou 50 mm', texte: "Notre spécialité : elle garde la chaleur ou la fraîcheur de l'air et empêche la condensation." },
    { titre: 'La finition aluminium', texte: "Elle protège l'isolant et donne un rendu propre et durable." },
];
</script>

<template>
    <section class="bg-neutre-100">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 md:grid-cols-[1.15fr_1fr] md:gap-12 md:py-20">
            <svg viewBox="0 0 560 420" role="img" aria-labelledby="coupe-gaine-titre" class="h-auto w-full">
                <title id="coupe-gaine-titre">Coupe d'une gaine de ventilation rectangulaire calorifugée : 1 la gaine, 2 la laine de verre, 3 la finition aluminium</title>
                <defs>
                    <linearGradient id="coupe-alu" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#F3F6F9" /><stop offset=".45" stop-color="#C5CED8" />
                        <stop offset=".7" stop-color="#EEF2F6" /><stop offset="1" stop-color="#AEB9C5" />
                    </linearGradient>
                    <linearGradient id="coupe-alu-dessus" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#E4E9EF" /><stop offset="1" stop-color="#BCC6D1" />
                    </linearGradient>
                    <linearGradient id="coupe-alu-cote" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#C9D2DC" /><stop offset="1" stop-color="#9FABB8" />
                    </linearGradient>
                    <pattern id="coupe-fibres" width="12" height="12" patternUnits="userSpaceOnUse" patternTransform="rotate(25)">
                        <rect width="12" height="12" fill="#EBC45A" />
                        <path d="M0 3 Q3 1 6 3 T12 3 M0 9 Q3 7 6 9 T12 9" stroke="#D9A93A" stroke-width="1.2" fill="none" />
                    </pattern>
                    <marker id="coupe-pointe" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="7" markerHeight="7" orient="auto">
                        <path d="M0 0 L10 5 L0 10 z" fill="#2F5679" />
                    </marker>
                </defs>
                <!-- Profondeur de la gaine : dessus et côté en aluminium -->
                <path d="M70 120 L190 40 L520 40 L400 120 Z" fill="url(#coupe-alu-dessus)" />
                <path d="M400 120 L520 40 L520 300 L400 380 Z" fill="url(#coupe-alu-cote)" />
                <path d="M70 120 L190 40 L520 40 L520 300 L400 380" fill="none" stroke="#8D99A6" stroke-width="1.5" />
                <!-- Face coupée : aluminium, laine de verre, tôle, air -->
                <rect x="70" y="120" width="330" height="260" fill="url(#coupe-alu)" stroke="#8D99A6" stroke-width="1.5" />
                <rect x="76" y="126" width="318" height="248" fill="url(#coupe-fibres)" />
                <rect x="120" y="170" width="230" height="160" fill="#8A97A6" />
                <rect x="124" y="174" width="222" height="152" fill="#EEF4F9" />
                <g stroke="#7F9FBD" stroke-width="3" fill="none" stroke-linecap="round" marker-end="url(#coupe-pointe)">
                    <path d="M165 218 Q235 205 305 218" /><path d="M165 252 Q235 239 305 252" /><path d="M165 286 Q235 273 305 286" />
                </g>
                <!-- Repères de la légende -->
                <g font-family="Barlow, sans-serif" font-weight="600" font-size="16" fill="#FFFFFF" text-anchor="middle">
                    <circle cx="235" cy="174" r="15" fill="#001E36" /><text x="235" y="180">1</text>
                    <circle cx="98" cy="250" r="15" fill="#001E36" /><text x="98" y="256">2</text>
                    <circle cx="235" cy="120" r="15" fill="#001E36" /><text x="235" y="126">3</text>
                </g>
            </svg>

            <div>
                <h2 class="font-display text-3xl font-bold italic text-marine-900">Ce que nous posons sur vos gaines</h2>
                <p class="mt-4 max-w-md text-neutre-600">
                    Une gaine calorifugée par MBK, vue en coupe. Réseaux rectangulaires et circulaires,
                    au sol et en l'air, coudes et local technique compris.
                </p>
                <ol class="mt-7 grid gap-5">
                    <li v-for="(couche, i) in couches" :key="couche.titre" class="grid grid-cols-[2.5rem_1fr] items-start gap-3.5">
                        <span aria-hidden="true" class="flex size-10 items-center justify-center rounded-full bg-marine-900 font-semibold text-white">{{ i + 1 }}</span>
                        <div>
                            <h3 class="font-semibold text-marine-900">{{ couche.titre }}</h3>
                            <p class="mt-0.5 text-sm text-neutre-600">{{ couche.texte }}</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </section>
</template>
