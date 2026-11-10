// Exports du logo depuis les SVG de public/images/marque (lancé par render.sh dans l'image Playwright) :
// PNG à fond transparent pour le web, les mails et les documents ; PDF vectoriels pour l'impression.
import { chromium } from 'playwright';
import { mkdirSync, readFileSync } from 'node:fs';

const SRC = '/repo/public/images/marque';
const KIT = '/repo/docs/marque/kit-logo';
mkdirSync(`${KIT}/png`, { recursive: true });
mkdirSync(`${KIT}/pdf`, { recursive: true });
mkdirSync(`${KIT}/svg`, { recursive: true });

const logos = ['mbk-isolation-logo', 'mbk-isolation-logo-negatif', 'mbk-isolation-logo-noir', 'mbk-isolation-logo-blanc', 'mbk-sigle', 'mbk-sigle-negatif'];
const carres = ['mbk-icone', 'mbk-icone-clair', 'mbk-profil'];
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
  // PDF vectoriel à la taille du dessin (545 × 145 pt ≈ 19 × 5 cm), agrandissable sans perte
  const svg = readFileSync(`${SRC}/${nom}.svg`, 'utf8');
  await page.setContent(`<style>@page{size:545px 145px;margin:0}html,body{margin:0}svg{display:block;width:545px;height:${nom.includes('sigle') ? 99 : 145}px}</style>${svg}`);
  await page.pdf({ path: `${KIT}/pdf/${nom}.pdf`, width: '545px', height: nom.includes('sigle') ? '99px' : '145px', printBackground: true });
}
for (const nom of carres) {
  for (const largeur of [180, 512, 1024]) await rendre(nom, largeur, `${KIT}/png/${nom}-${largeur}.png`);
}
// PNG servi par le site (signature mail : affiché à 240 px, net sur écran haute densité)
await rendre('mbk-isolation-logo', 480, `${SRC}/mbk-isolation-logo-480.png`);
await browser.close();
console.log('exports terminés');
