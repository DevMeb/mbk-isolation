#!/bin/bash
# Captures d'écran de toutes les pages (desktop 1280×800 et mobile 390×844), menu mobile ouvert,
# focus clavier et erreurs du formulaire. Sortie : .superpowers/screenshots/ (non versionné).
# Usage : bash scripts/screenshots.sh   (depuis la racine, après npm run build)
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/.superpowers/screenshots"
APP=shots-app
PW_IMAGE="mcr.microsoft.com/playwright:v1.64.1-noble"
mkdir -p "$OUT"
docker rm -f "$APP" >/dev/null 2>&1 || true
~/.local/bin/dphp php artisan migrate --force >/dev/null
~/.local/bin/dphp php artisan db:seed --force >/dev/null
docker run -d --name "$APP" -u "$(id -u):$(id -g)" -e HOME=/tmp -v "$ROOT:/app" -w /app mbk-php-dev \
    php artisan serve --host=0.0.0.0 --port=8000 >/dev/null
trap 'docker rm -f "$APP" >/dev/null 2>&1' EXIT
sleep 3

cat > "$OUT/shoot.mjs" <<'JS'
import { chromium } from 'playwright';
const base = 'http://localhost:8000';
const pages = [['accueil', '/'], ['services', '/services'], ['service', '/services/calorifuge-thermique'],
  ['realisations', '/realisations'], ['certifications', '/certifications'], ['devis', '/devis'], ['404', '/page-inexistante']];
const sizes = { desktop: { width: 1280, height: 800 }, mobile: { width: 390, height: 844 } };
const browser = await chromium.launch();
for (const [size, viewport] of Object.entries(sizes)) {
  const page = await browser.newPage({ viewport });
  for (const [name, url] of pages) {
    await page.goto(base + url, { waitUntil: 'networkidle' });
    await page.evaluate(() => document.fonts.ready);
    const overflow = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth);
    if (overflow) console.log(`DÉBORDEMENT HORIZONTAL : ${size} ${url}`);
    await page.screenshot({ path: `/out/${size}-${name}.png`, fullPage: true });
  }
  if (size === 'mobile') {
    await page.goto(base + '/', { waitUntil: 'networkidle' });
    await page.click('button[aria-controls="menu-mobile"]');
    await page.screenshot({ path: '/out/mobile-accueil-menu-ouvert.png' });
  }
  if (size === 'desktop') {
    await page.goto(base + '/', { waitUntil: 'networkidle' });
    await page.keyboard.press('Tab');
    await page.screenshot({ path: '/out/desktop-focus-1-evitement.png' });
    await page.keyboard.press('Tab');
    await page.screenshot({ path: '/out/desktop-focus-2-logo.png' });
    for (let i = 0; i < 5; i++) await page.keyboard.press('Tab');
    await page.screenshot({ path: '/out/desktop-focus-7-cta.png' });
    await page.goto(base + '/devis', { waitUntil: 'networkidle' });
    await page.evaluate(() => document.querySelectorAll('[required]').forEach((e) => e.removeAttribute('required')));
    await page.click('button[type="submit"]');
    await page.waitForTimeout(1500);
    await page.screenshot({ path: '/out/desktop-devis-erreurs.png', fullPage: true });
  }
  await page.close();
}
await browser.close();
JS

docker run --rm --network "container:$APP" -v "$OUT:/out" -w /tmp "$PW_IMAGE" sh -c \
    "npm init -y >/dev/null 2>&1 && npm install --silent playwright@1.64.1 >/dev/null 2>&1 && cp /out/shoot.mjs . && node shoot.mjs"
find "$OUT" -maxdepth 1 -name "*.png" | wc -l
