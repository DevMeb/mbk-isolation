#!/usr/bin/env python3
"""Prépare la plaquette pour l'impression PDF : insère la carte d'Île-de-France (données du site)
dans le gabarit scripts/brand-assets/plaquette.html → scripts/brand-assets/out/plaquette.html."""
import json
from pathlib import Path

ICI = Path(__file__).resolve().parent
carte = json.loads((ICI.parents[1] / 'resources/js/data/ile-de-france.json').read_text())
px, py = carte['paris']
chemins = ''.join(
    f'<path d="{d["d"]}" fill="{"#E8650A" if d["code"] == "75" else "#062641"}" stroke="#1B4062" stroke-width="1" stroke-linejoin="round"/>'
    for d in carte['departements']
)
svg = (f'<svg viewBox="{carte["viewBox"]}" role="img" aria-label="Île-de-France, Paris mis en avant">{chemins}'
       f'<circle cx="{px}" cy="{py}" r="13" fill="#E8650A" fill-opacity=".25"/><circle cx="{px}" cy="{py}" r="4" fill="#fff"/>'
       f'<text x="{px + 16}" y="{py - 12}" fill="#fff" font-family="Barlow" font-weight="600" font-size="15">Paris</text></svg>')

gabarit = (ICI / 'plaquette.html').read_text()
(ICI / 'out').mkdir(exist_ok=True)
(ICI / 'out' / 'plaquette.html').write_text(gabarit.replace('<!--CARTE-->', svg).replace("'../../", "'../../../").replace('"../../', '"../../../'))
print('out/plaquette.html')
