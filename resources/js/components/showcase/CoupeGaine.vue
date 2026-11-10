<script setup>
// Une gaine calorifugée par MBK, étape par étape le long du réseau : gaine nue, laine de verre
// (épaisseur visible sur la tranche), finition aluminium. Illustration vectorielle aux couleurs
// de la charte (pas une photo) ; les repères 1-2-3 renvoient à la légende.
const couches = [
    { titre: 'La gaine nue', texte: 'Le réseau existant ou neuf, rectangulaire ou circulaire, que nous habillons sans en modifier le tracé.' },
    { titre: 'La laine de verre, 25 ou 50 mm', texte: "Notre spécialité : elle garde la chaleur ou la fraîcheur de l'air et empêche la condensation." },
    { titre: 'La finition aluminium', texte: "Elle protège l'isolant et donne un rendu propre et durable." },
];
</script>

<template>
    <section class="bg-neutre-100">
        <div class="mx-auto max-w-6xl px-4 py-16 md:py-20">
            <h2 class="font-display text-3xl font-bold italic text-marine-900 md:text-4xl">Ce que nous posons sur vos gaines</h2>
            <p class="mt-4 max-w-2xl text-neutre-600">
                Une gaine calorifugée par MBK, étape par étape. Réseaux rectangulaires et circulaires,
                au sol et en l'air, coudes et local technique compris.
            </p>

            <svg viewBox="30 106 840 212" role="img" aria-labelledby="gaine-titre" class="mt-8 h-auto w-full max-w-4xl">
                <title id="gaine-titre">Gaine de ventilation en trois tronçons : 1 la gaine nue, 2 habillée de laine de verre, 3 finie en aluminium</title>
                <defs>
                    <linearGradient id="gaine-acier-face" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#D5DCE3" /><stop offset=".5" stop-color="#B7C1CB" /><stop offset="1" stop-color="#9AA6B2" /></linearGradient>
                    <linearGradient id="gaine-acier-dessus" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="#E4E9EE" /><stop offset="1" stop-color="#C9D1D9" /></linearGradient>
                    <linearGradient id="gaine-acier-cote" x1="1" y1="0" x2="0" y2="0"><stop offset="0" stop-color="#A9B4BF" /><stop offset="1" stop-color="#8E9AA7" /></linearGradient>
                    <pattern id="gaine-paillettes" width="22" height="22" patternUnits="userSpaceOnUse" patternTransform="rotate(-18)">
                        <path d="M0 6 L9 4 M12 15 L21 13 M4 19 L10 18" stroke="#FFFFFF" stroke-opacity=".35" stroke-width="1" />
                    </pattern>
                    <pattern id="gaine-laine" width="16" height="12" patternUnits="userSpaceOnUse">
                        <rect width="16" height="12" fill="#EBC45A" />
                        <path d="M0 4 Q4 1 8 4 T16 4 M0 10 Q4 7 8 10 T16 10" stroke="#D3A43A" stroke-width="1.3" fill="none" />
                        <path d="M3 7 Q6 5 9 7" stroke="#F6DC8C" stroke-width="1" fill="none" />
                    </pattern>
                    <pattern id="gaine-laine-tranche" width="7" height="7" patternUnits="userSpaceOnUse" patternTransform="rotate(55)">
                        <rect width="7" height="7" fill="#DDB24A" />
                        <path d="M0 2 L7 2 M0 5.5 L7 5.5" stroke="#C4942E" stroke-width="1" />
                    </pattern>
                    <linearGradient id="gaine-alu-face" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F4F6F8" /><stop offset=".35" stop-color="#C8D0D8" /><stop offset=".6" stop-color="#EEF1F4" /><stop offset="1" stop-color="#A9B3BE" /></linearGradient>
                    <linearGradient id="gaine-alu-dessus" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#E9EDF1" /><stop offset=".5" stop-color="#FFFFFF" /><stop offset="1" stop-color="#D6DDE4" /></linearGradient>
                </defs>

                <!-- 3. Finition aluminium : bandes de raccord, quelques plis -->
                <path d="M580 150 L860 150 L810 114 L530 114 Z" fill="url(#gaine-alu-dessus)" />
                <rect x="580" y="150" width="280" height="160" fill="url(#gaine-alu-face)" />
                <g stroke="#9FAAB6" stroke-width="1.2" opacity=".8">
                    <path d="M650 150 L650 310 M650 150 L600 114" /><path d="M720 150 L720 310 M720 150 L670 114" /><path d="M790 150 L790 310 M790 150 L740 114" />
                </g>
                <g stroke="#FFFFFF" stroke-width="1" opacity=".7" fill="none">
                    <path d="M598 190 l14 -4 l10 6" /><path d="M676 250 l12 5 l9 -6" /><path d="M742 205 l15 -3" /><path d="M812 270 l10 4 l8 -5" />
                </g>
                <path d="M580 150 L860 150 L860 310 L580 310 Z M580 150 L530 114 L810 114 L860 150" fill="none" stroke="#7F8B98" stroke-width="1.5" />

                <!-- 2. Laine de verre : face, dessus et tranche (épaisseur visible) -->
                <path d="M330 152 L580 152 L530 116 L280 116 Z" fill="url(#gaine-laine)" />
                <path d="M330 152 L580 152 L530 116 L280 116 Z" fill="#FFFFFF" opacity=".18" />
                <rect x="330" y="152" width="250" height="156" fill="url(#gaine-laine)" />
                <path d="M330 152 L330 308 L280 272 L280 116 Z" fill="url(#gaine-laine-tranche)" />
                <path d="M330 152 L580 152 L580 308 L330 308 Z M330 152 L280 116 L530 116 L580 152 M330 308 L280 272 L280 116" fill="none" stroke="#B88A28" stroke-width="1.3" />
                <path d="M580 152 q4 10 -2 20 q6 12 0 26 q5 14 -1 30 q6 14 0 30 q5 12 1 24 q4 14 2 26" fill="none" stroke="#C99A30" stroke-width="2" />

                <!-- 1. Gaine nue en acier galvanisé, ouverte à gauche, avec sa bride -->
                <path d="M120 170 L330 170 L280 134 L70 134 Z" fill="url(#gaine-acier-dessus)" />
                <rect x="120" y="170" width="210" height="120" fill="url(#gaine-acier-face)" />
                <rect x="120" y="170" width="210" height="120" fill="url(#gaine-paillettes)" />
                <path d="M120 170 L120 290 L70 254 L70 134 Z" fill="url(#gaine-acier-cote)" />
                <path d="M116 173 L116 287 L74 257 L74 137 Z" fill="#0F2B45" />
                <path d="M116 173 L116 287 L74 257 L74 137 Z" fill="none" stroke="#C9D1D9" stroke-width="3" />
                <path d="M120 170 L330 170 L330 290 L120 290 Z M120 170 L70 134 L280 134 L330 170" fill="none" stroke="#7F8B98" stroke-width="1.5" />
                <path d="M200 166 L200 294 M200 166 L150 130" stroke="#8A96A3" stroke-width="5" />

                <!-- Air qui entre dans la gaine -->
                <g stroke="#7F9FBD" stroke-width="3" fill="none" stroke-linecap="round">
                    <path d="M40 168 L64 186" /><path d="M40 196 L64 214" /><path d="M40 224 L64 242" />
                </g>

                <!-- Repères de la légende -->
                <g font-family="Barlow, sans-serif" font-weight="600" font-size="25" text-anchor="middle" fill="#FFFFFF">
                    <circle cx="250" cy="230" r="23" fill="#001E36" /><text x="250" y="239">1</text>
                    <circle cx="455" cy="230" r="23" fill="#001E36" /><text x="455" y="239">2</text>
                    <circle cx="720" cy="230" r="23" fill="#001E36" /><text x="720" y="239">3</text>
                </g>
            </svg>

            <ol class="mt-8 grid gap-5 md:grid-cols-3 md:gap-6">
                <li v-for="(couche, i) in couches" :key="couche.titre" class="grid grid-cols-[2.5rem_1fr] items-start gap-3.5">
                    <span aria-hidden="true" class="flex size-10 items-center justify-center rounded-full bg-marine-900 font-semibold text-white">{{ i + 1 }}</span>
                    <div>
                        <h3 class="font-semibold text-marine-900">{{ couche.titre }}</h3>
                        <p class="mt-0.5 text-sm text-neutre-600">{{ couche.texte }}</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>
</template>
