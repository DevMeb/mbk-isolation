// Affichage des montants stockés en centimes (entiers).
const format = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' });

export function euros(centimes) {
    return format.format((centimes ?? 0) / 100);
}

// Valeur de champ de saisie : 1300 → « 13,00 » ; null → ''.
export function saisieEuros(centimes) {
    if (centimes === null || centimes === undefined) return '';
    return (centimes / 100).toFixed(2).replace('.', ',');
}

// Quantité saisie (« 12,35 », « 1 234.5 ») en centièmes entiers, sans flottant ; invalide → 0.
export function centiemes(saisie) {
    const texte = String(saisie ?? '').replace(/[\s  ]/g, '').replace(',', '.');
    const correspondance = /^(\d*)(?:\.(\d{0,2}))?$/.exec(texte);
    if (!correspondance || texte === '' || texte === '.') return 0;
    return Number(correspondance[1] || '0') * 100 + Number((correspondance[2] ?? '').padEnd(2, '0'));
}

// Total HT d'une ligne en centimes, arrondi comme le serveur (au centime, la moitié vers le haut).
export function totalLigneCentimes(quantite, prixUnitaireCentimes) {
    return Math.floor((centiemes(quantite) * prixUnitaireCentimes + 50) / 100);
}
