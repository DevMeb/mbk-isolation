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
