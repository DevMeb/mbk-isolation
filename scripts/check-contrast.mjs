#!/usr/bin/env node
// Contrôle des contrastes WCAG des couleurs de la marque (resources/css/app.css, bloc @theme)
// et des usages de texte orange clair. Sans dépendance. Code 1 au premier échec.
// Usage : node scripts/check-contrast.mjs
import { readFileSync, readdirSync, statSync } from 'node:fs';
import { join, relative } from 'node:path';

const ROOT = new URL('..', import.meta.url).pathname;
const css = readFileSync(join(ROOT, 'resources/css/app.css'), 'utf8');

const colors = { blanc: '#FFFFFF' };
for (const [, name, hex] of css.matchAll(/--color-([a-z]+-\d+):\s*(#[0-9A-Fa-f]{6})/g)) {
    colors[name] = hex;
}

const luminance = (hex) => {
    const c = [1, 3, 5].map((i) => parseInt(hex.slice(i, i + 2), 16) / 255)
        .map((v) => (v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4));
    return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
};
const ratio = (a, b) => {
    const [hi, lo] = [luminance(a), luminance(b)].sort((x, y) => y - x);
    return (hi + 0.05) / (lo + 0.05);
};

// [texte, fond, minimum] — 4.5 = texte (WCAG AA), 3 = anneau de focus / élément graphique
const PAIRS = [
    ['marine-900', 'blanc', 4.5],
    ['neutre-700', 'blanc', 4.5],
    ['neutre-600', 'blanc', 4.5],
    ['neutre-600', 'neutre-50', 4.5],
    ['neutre-600', 'neutre-100', 4.5],
    ['blanc', 'accent-600', 4.5],
    ['blanc', 'accent-700', 4.5],
    ['accent-700', 'blanc', 4.5],
    ['accent-500', 'marine-900', 4.5],
    ['accent-500', 'marine-950', 4.5],
    ['blanc', 'marine-950', 4.5],
    ['marine-200', 'marine-950', 4.5],
    ['marine-200', 'marine-900', 4.5],
    ['marine-100', 'marine-950', 4.5],
    ['marine-100', 'marine-900', 4.5],
    ['marine-700', 'marine-50', 4.5],
    ['accent-600', 'blanc', 3],
    ['accent-500', 'marine-950', 3],
    ['neutre-500', 'blanc', 3], // bordure des champs de formulaire (WCAG 1.4.11)
];

// Fichiers dont tout le contenu est sur fond marine (texte orange clair autorisé)
const DARK_CONTEXT = [
    'components/layout/Footer.vue',
    'components/layout/Header.vue',
    'components/brand/Logo.vue',
    'components/brand/PageBanner.vue',
    'components/brand/HomeHero.vue',
    'layouts/AdminLayout.vue', // texte orange uniquement dans l'en-tête marine-950
];

let failed = false;

for (const [fg, bg, min] of PAIRS) {
    if (!colors[fg] || !colors[bg]) {
        console.log(`KO  couleur absente : ${!colors[fg] ? fg : bg}`);
        failed = true;
        continue;
    }
    const r = ratio(colors[fg], colors[bg]);
    const ok = r >= min;
    console.log(`${ok ? 'OK' : 'KO'}  ${r.toFixed(2)}  ${fg} sur ${bg} (min ${min})`);
    if (!ok) failed = true;
}

const walk = (dir) => readdirSync(dir).flatMap((f) => {
    const p = join(dir, f);
    return statSync(p).isDirectory() ? walk(p) : p.endsWith('.vue') ? [p] : [];
});
const jsDir = join(ROOT, 'resources/js');
const LIGHT_ORANGE_TEXT = /(?:^|[\s"':])text-accent-(?:50|100|200|300|400|500|600)\b/;
for (const file of walk(jsDir)) {
    const rel = relative(jsDir, file);
    if (DARK_CONTEXT.includes(rel)) continue;
    readFileSync(file, 'utf8').split('\n').forEach((line, i) => {
        if (LIGHT_ORANGE_TEXT.test(line) && !line.includes('bg-marine-')) {
            console.log(`KO  texte orange clair hors fond marine : ${rel}:${i + 1}`);
            failed = true;
        }
    });
}

// Bordure des champs de formulaire : ≥ 3:1 sur blanc (WCAG 1.4.11) → neutre-500 minimum
const FIELDS = ['components/ui/Input.vue', 'components/ui/Select.vue', 'components/ui/Textarea.vue', 'components/showcase/PortfolioFilter.vue'];
for (const rel of FIELDS) {
    readFileSync(join(jsDir, rel), 'utf8').split('\n').forEach((line, i) => {
        if (/border-neutre-(?:50|100|200|300|400)\b/.test(line)) {
            console.log(`KO  bordure de champ trop pâle (< 3:1) : ${rel}:${i + 1}`);
            failed = true;
        }
    });
}

process.exit(failed ? 1 : 0);
