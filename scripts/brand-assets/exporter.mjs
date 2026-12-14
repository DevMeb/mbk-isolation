// Exports du logo depuis les SVG de public/images/marque (lancé par render.sh dans l'image Playwright) :
// PNG à fond transparent pour le web, les mails et les documents ; PDF vectoriels pour l'impression.
import { chromium } from 'playwright';
import { mkdirSync, readFileSync } from 'node:fs';

const SRC = '/repo/public/images/marque';
const KIT = '/repo/docs/marque/kit-logo';
mkdirSync(`${KIT}/png`, { recursive: true });
mkdirSync(`${KIT}/pdf`, { recursive: true });
mkdirSync(`${KIT}/svg`, { recursive: true });

const logos = ['km-isolation-logo', 'km-isolation-logo-negatif', 'km-isolation-logo-noir', 'km-isolation-logo-blanc', 'km-sigle', 'km-sigle-negatif'];
const carres = ['km-icone', 'km-icone-clair', 'km-profil'];
const browser = await chromium.launch();
const page = await browser.newPage();

async function rendre(nom, largeur, sortie) {
  const svg = readFileSync(`${SRC}/${nom}.svg`, 'utf8');
  const [, w, h] = /viewBox="0 0 ([\d.]+) ([\d.]+)"/.exec(svg).map(Number);
  const hauteur = Math.round((largeur * h) / w);
  await page.setViewportSize({ width: largeur, height: hauteur });
  await page.setContent(`<style>html,body{margin:0;background:transparent}svg{display:block;width:${largeur}px;height:${hauteur}px}</style>${svg}`);
  await page.screenshot({ path: sortie, omitBackground: true });
}

for (const nom of logos) {
  for (const largeur of [240, 480, 1200, 2400]) await rendre(nom, largeur, `${KIT}/png/${nom}-${largeur}.png`);
  // PDF vectoriel à la taille du dessin (dimensions lues dans le viewBox), agrandissable sans perte
  const svg = readFileSync(`${SRC}/${nom}.svg`, 'utf8');
  const [, w, h] = /viewBox="0 0 ([\d.]+) ([\d.]+)"/.exec(svg).map(Number);
  await page.setContent(`<style>@page{size:${w}px ${h}px;margin:0}html,body{margin:0}svg{display:block;width:${w}px;height:${h}px}</style>${svg}`);
  await page.pdf({ path: `${KIT}/pdf/${nom}.pdf`, width: `${w}px`, height: `${h}px`, printBackground: true });
}
for (const nom of carres) {
  for (const largeur of [180, 512, 1024]) await rendre(nom, largeur, `${KIT}/png/${nom}-${largeur}.png`);
}
// PNG servi par le site (signature mail : affiché à 240 px, net sur écran haute densité)
await rendre('km-isolation-logo', 480, `${SRC}/km-isolation-logo-480.png`);
// Logo négatif servi par le site pour l'en-tête bleu marine des mails (même largeur que celui de la signature)
await rendre('km-isolation-logo-negatif', 480, `${SRC}/km-isolation-logo-negatif-480.png`);
await browser.close();
console.log('exports terminés');
