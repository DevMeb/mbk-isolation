#!/bin/bash
# Génère les fichiers de marque versionnés dans public/ à partir des gabarits HTML
# (polices du site, rendues par Chromium headless dans l'image Playwright).
# Usage : bash scripts/brand-assets/render.sh   (depuis la racine du dépôt, après npm ci)
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
IMAGE="mcr.microsoft.com/playwright:v1.64.1-noble"
OUT="$ROOT/scripts/brand-assets/out"
mkdir -p "$OUT" "$ROOT/public/images"

# Logo vectoriel (SVG) puis exports PNG/PDF du kit (docs/marque/kit-logo)
python3 -I "$ROOT/scripts/brand-assets/logo.py"
docker run --rm -u "$(id -u):$(id -g)" -e HOME=/tmp -v "$ROOT:/repo" -w /tmp "$IMAGE" sh -c \
    "npm init -y >/dev/null 2>&1 && npm install --silent playwright@1.64.1 >/dev/null 2>&1 && cp /repo/scripts/brand-assets/exporter.mjs . && node exporter.mjs"
cp "$ROOT"/public/images/marque/*.svg "$ROOT/docs/marque/kit-logo/svg/"
cp "$ROOT/public/images/marque/mbk-icone.svg" "$ROOT/public/favicon.svg"

shot() {  # $1 = gabarit, $2 = fichier de sortie, $3 = largeur, $4 = hauteur, $5 = facteur d'échelle
    docker run --rm -u "$(id -u):$(id -g)" -e HOME=/tmp -v "$ROOT:/repo" "$IMAGE" sh -c \
        "chrome=\$(ls -d /ms-playwright/chromium-*/chrome-linux*/chrome | head -1); \
         \"\$chrome\" --headless=new --no-sandbox --disable-gpu --hide-scrollbars --allow-file-access-from-files \
           --force-device-scale-factor=$5 --window-size=$3,$4 --virtual-time-budget=3000 \
           --screenshot=/repo/scripts/brand-assets/out/$2 file:///repo/scripts/brand-assets/$1 >/dev/null 2>&1"
}

shot og.html og-default.png 1200 630 1
shot favicon.html apple-touch-icon.png 180 180 1
shot favicon.html favicon-32.png 64 64 0.5

cp "$OUT/og-default.png" "$ROOT/public/images/og-default.png"
cp "$OUT/apple-touch-icon.png" "$ROOT/public/apple-touch-icon.png"
# .ico contenant le PNG 32 px (format accepté par tous les navigateurs actuels)
python3 -I - "$OUT/favicon-32.png" "$ROOT/public/favicon.ico" <<'PY'
import struct, sys
png = open(sys.argv[1], 'rb').read()
header = struct.pack('<HHH', 0, 1, 1)
entry = struct.pack('<BBBBHHII', 32, 32, 0, 0, 1, 32, len(png), 6 + 16)
open(sys.argv[2], 'wb').write(header + entry + png)
PY
echo "Fichiers générés : public/images/marque/, public/images/og-default.png, public/apple-touch-icon.png, public/favicon.ico, public/favicon.svg, docs/marque/kit-logo/"

# Charte graphique (PDF A4) et archive à transmettre (charte + kit-logo)
docker run --rm -u "$(id -u):$(id -g)" -e HOME=/tmp -v "$ROOT:/repo" "$IMAGE" sh -c \
    "chrome=\$(ls -d /ms-playwright/chromium-*/chrome-linux*/chrome | head -1); \
     \"\$chrome\" --headless=new --no-sandbox --disable-gpu --allow-file-access-from-files --no-pdf-header-footer \
       --virtual-time-budget=5000 --print-to-pdf=/repo/docs/marque/charte-graphique-mbk-isolation.pdf \
       file:///repo/docs/marque/charte.html >/dev/null 2>&1"
# Plaquette commerciale (4 pages A4), carte d'Île-de-France insérée depuis les données du site
python3 -I "$ROOT/scripts/brand-assets/plaquette.py" >/dev/null
docker run --rm -u "$(id -u):$(id -g)" -e HOME=/tmp -v "$ROOT:/repo" "$IMAGE" sh -c \
    "chrome=\$(ls -d /ms-playwright/chromium-*/chrome-linux*/chrome | head -1); \
     \"\$chrome\" --headless=new --no-sandbox --disable-gpu --allow-file-access-from-files --no-pdf-header-footer \
       --virtual-time-budget=6000 --print-to-pdf=/repo/docs/marque/plaquette-mbk-isolation.pdf \
       file:///repo/scripts/brand-assets/out/plaquette.html >/dev/null 2>&1"
(cd "$ROOT/docs/marque" && rm -f MBK-ISOLATION-identite-visuelle.zip \
    && python3 -I -m zipfile -c MBK-ISOLATION-identite-visuelle.zip charte-graphique-mbk-isolation.pdf plaquette-mbk-isolation.pdf kit-logo)
echo "Charte, plaquette et archive : docs/marque/charte-graphique-mbk-isolation.pdf, docs/marque/plaquette-mbk-isolation.pdf, docs/marque/MBK-ISOLATION-identite-visuelle.zip"
