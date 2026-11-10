#!/usr/bin/env python3
"""Logo MBK ISOLATION en vectoriel, redessiné à partir de l'image d'origine (générée par IA).

Chaque lettre est dessinée droite (coordonnées « u, y »), puis inclinée par calcul : x = u + pente × (base − y).
Les arrondis sont des courbes de Bézier, que l'inclinaison (transformation affine) conserve exactement :
les SVG produits ne contiennent que des tracés, sans transformation ni police.

Usage : python3 scripts/brand-assets/logo.py  → public/images/marque/*.svg
"""
from pathlib import Path

MARINE, ORANGE, BLANC, NOIR = '#001E36', '#E8650A', '#FFFFFF', '#000000'
K = 0.5523  # quart de cercle en Bézier cubique

# --- MBK : hauteur 6,5 → 93, pente 0,375 -------------------------------------------------------
H, B1, P1 = 6.5, 93.0, 0.375
# --- ISOLATION : hauteur 106,5 → 138,5, pente 0,27, épaisseur 8,5 ----------------------------------
H2, B2, P2, T = 106.5, 138.5, 0.27, 8.5


def incline(points, base, pente):
    return [(round(u + pente * (base - y), 2), y) for u, y in points]


def chemin(segments, base, pente):
    """segments : [('M', (u,y)), ('L', (u,y)), ('C', (c1, c2, p)), ('Z',)] → attribut d inclinée."""
    morceaux = []
    for seg in segments:
        if seg[0] == 'Z':
            morceaux.append('Z')
            continue
        pts = incline(seg[1:] if seg[0] != 'C' else list(seg[1]), base, pente)
        morceaux.append(seg[0] + ' '.join(f'{x:g},{y:g}' for x, y in pts))
    return ''.join(morceaux)


def polygone(points, base, pente):
    return chemin([('M', points[0])] + [('L', p) for p in points[1:]] + [('Z',)], base, pente)


def rect_arrondi(u0, y0, u1, y1, r, base, pente, sens=1):
    """Rectangle à coins arrondis (r) ; sens=-1 parcourt à l'envers (trou en nonzero)."""
    c = r * K
    s = [('M', (u0 + r, y0)), ('L', (u1 - r, y0)), ('C', ((u1 - r + c, y0), (u1, y0 + r - c), (u1, y0 + r))),
         ('L', (u1, y1 - r)), ('C', ((u1, y1 - r + c), (u1 - r + c, y1), (u1 - r, y1))), ('L', (u0 + r, y1)),
         ('C', ((u0 + r - c, y1), (u0, y1 - r + c), (u0, y1 - r))), ('L', (u0, y0 + r)),
         ('C', ((u0, y0 + r - c), (u0 + r - c, y0), (u0 + r, y0))), ('Z',)]
    if sens == -1:
        s = inverse(s)
    return chemin(s, base, pente)


def fente(u0, y0, u1, y1, base, pente):
    """Contre-forme du B : bout gauche droit, bout droit en demi-cercle ; parcours inverse (trou)."""
    r = (y1 - y0) / 2
    c = r * K
    s = [('M', (u0, y0)), ('L', (u0, y1)), ('L', (u1 - r, y1)), ('C', ((u1 - r + c, y1), (u1, y1 - r + c), (u1, y1 - r))),
         ('C', ((u1, y0 + r - c), (u1 - r + c, y0), (u1 - r, y0))), ('Z',)]
    return chemin(s, base, pente)


def inverse(s):
    pts = []  # liste de (type, points jusqu'au point d'arrivée)
    cur = s[0][1]
    trace = []
    for seg in s[1:]:
        if seg[0] == 'L':
            trace.append(('L', cur, (), seg[1])); cur = seg[1]
        elif seg[0] == 'C':
            c1, c2, p = seg[1]
            trace.append(('C', cur, (c1, c2), p)); cur = p
    out = [('M', cur)]
    for typ, debut, ctrl, fin in reversed(trace):
        out.append(('L', debut) if typ == 'L' else ('C', (ctrl[1], ctrl[0], debut)))
    return out + [('Z',)]


# M : jambages de 37,5, V symétrique centré sur 97,25
M = polygone([(6, H), (6, B1), (43.5, B1), (43.5, 44), (97.25, B1), (150.75, 44), (150.75, B1), (188.5, B1),
              (188.5, H), (146.25, H), (97.25, 53), (48.25, H)], B1, P1)

# B : panses arrondies, taille marquée, deux fentes à bout rond
B = chemin([('M', (201, H)), ('L', (325.5, H)), ('C', ((338.75, H), (349.5, H + 13.25), (349.5, 31))),
            ('C', ((349.5, 40), (346, 46), (339, 46.5))), ('C', ((345, 47), (356, 55), (356, 64))),
            ('L', (356, 73)), ('C', ((356, 84), (342.6, B1), (326, B1))), ('L', (201, B1)), ('Z',)], B1, P1) \
    + fente(237, 25.5, 311.5, 40, B1, P1) + fente(237, 55.5, 313.5, 71, B1, P1)

# K : jambage, jambe marine, flèche orange
K_FUT = polygone([(366, H), (366, B1), (404, B1), (404, H)], B1, P1)
K_JAMBE = polygone([(447.1, 50.5), (526, B1), (468, B1), (421.25, 67)], B1, P1)
FLECHE = polygone([(411.25, 67), (412, 51), (455.75, H), (505, H)], B1, P1)


def polygone_arrondi(points, rayons, base, pente):
    """Polygone dont chaque sommet i est arrondi d'un rayon rayons[i] (0 = angle vif)."""
    n = len(points)
    segs = []
    for i, (u, y) in enumerate(points):
        r = rayons[i]
        if not r:
            segs.append(('M' if not segs else 'L', (u, y)))
            continue
        (pu, py), (nu, ny) = points[i - 1], points[(i + 1) % n]
        def vers(a, b, d):
            l = ((b[0] - a[0]) ** 2 + (b[1] - a[1]) ** 2) ** 0.5
            return (a[0] + (b[0] - a[0]) * d / l, a[1] + (b[1] - a[1]) * d / l)
        entree, sortie = vers((u, y), (pu, py), r), vers((u, y), (nu, ny), r)
        c1 = (entree[0] + (u - entree[0]) * K, entree[1] + (y - entree[1]) * K)
        c2 = (sortie[0] + (u - sortie[0]) * K, sortie[1] + (y - sortie[1]) * K)
        segs.append(('M' if not segs else 'L', entree))
        segs.append(('C', (c1, c2, sortie)))
    return chemin(segs + [('Z',)], base, pente)


y_mil = (H2 + B2) / 2
ISO_PLEINS = [
    polygone([(45.5, H2), (45.5, B2), (54, B2), (54, H2)], B2, P2),                      # I
    rect_arrondi(135, H2, 171, B2, 6, B2, P2) + rect_arrondi(135 + T, H2 + T, 171 - T, B2 - T, 1.5, B2, P2, -1),  # O
    chemin([('M', (250.5, B2)), ('L', (266.5, H2)), ('L', (274.5, H2)), ('L', (291.8, B2)), ('L', (283, B2)),
            ('L', (280.1, 132)), ('L', (260.75, 132)), ('L', (257.7, B2)), ('Z',),
            ('M', (270.1, 112.4)), ('L', (263.1, 127)), ('L', (277.5, 127)), ('Z',)], B2, P2),  # A
    polygone([(306.5, H2), (339, H2), (339, H2 + T), (327, H2 + T), (327, B2), (318.5, B2), (318.5, H2 + T),
              (306.5, H2 + T)], B2, P2),                                                   # T
    polygone([(362.5, H2), (362.5, B2), (370.75, B2), (370.75, H2)], B2, P2),             # I
    rect_arrondi(397, H2, 433, B2, 6, B2, P2) + rect_arrondi(397 + T, H2 + T, 433 - T, B2 - T, 1.5, B2, P2, -1),  # O
    polygone([(459.5, B2), (459.5, H2), (467.75, H2), (486, 128.6), (486, H2), (494.25, H2), (494.25, B2),
              (485.25, B2), (467.75, 117.4), (467.75, B2)], B2, P2),                      # N
]
ISO_PLEINS += [
    polygone_arrondi([(110, H2), (110, H2 + T), (86.5, H2 + T), (86.5, y_mil - T / 2), (112, y_mil - T / 2), (112, B2),
                      (80, B2), (80, B2 - T), (103.5, B2 - T), (103.5, y_mil + T / 2), (78, y_mil + T / 2), (78, H2)],
                     [0, 0, 1.5, 1.5, 6, 6, 0, 0, 1.5, 1.5, 6, 6], B2, P2),                                     # S
    polygone_arrondi([(198, H2), (206.5, H2), (206.5, B2 - T), (229.75, B2 - T), (229.75, B2), (198, B2)],
                     [0, 0, 1.5, 0, 0, 5], B2, P2),                                                              # L
]


def svg(encre, fleche, avec_texte=True, fond=None):
    if avec_texte:
        vb, w, h = '0 0 545 145', 545, 145
    else:
        vb, w, h = '0 0 545 99', 545, 99
    pleins = [M, B, K_FUT, K_JAMBE] + (ISO_PLEINS if avec_texte else [])
    corps = ''.join(f'<path d="{d}"/>' for d in pleins)
    fond_svg = f'<rect width="100%" height="100%" fill="{fond}"/>' if fond else ''
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="{vb}" width="{w}" height="{h}" role="img" aria-label="MBK ISOLATION">'
            f'<title>MBK ISOLATION</title>{fond_svg}'
            f'<g fill="{encre}" fill-rule="nonzero">{corps}</g>'
            f'<path fill="{fleche}" d="{FLECHE}"/></svg>\n')


def icone(fond, encre, fleche, taille=512, rx=0, marge=0.16):
    """Icône carrée : le K et sa flèche (élément le plus reconnaissable), centrés sur un fond plein."""
    x0, x1, y0, y1 = 366.0, 537.4, H, B1          # boîte englobante du K incliné
    l, h = x1 - x0, y1 - y0
    echelle = taille * (1 - 2 * marge) / max(l, h)
    tx = (taille - l * echelle) / 2 - x0 * echelle
    ty = (taille - h * echelle) / 2 - y0 * echelle
    fond_svg = f'<rect width="{taille}" height="{taille}" rx="{rx}" fill="{fond}"/>' if fond else ''
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {taille} {taille}" width="{taille}" height="{taille}" role="img" aria-label="MBK ISOLATION">'
            f'<title>MBK ISOLATION</title>{fond_svg}<g transform="translate({tx:.2f} {ty:.2f}) scale({echelle:.4f})">'
            f'<path fill="{encre}" d="{K_FUT}{K_JAMBE}"/><path fill="{fleche}" d="{FLECHE}"/></g></svg>\n')


def logo_carre(fond, encre, fleche, taille=512, marge=0.12):
    """Logo complet centré dans un carré (photo de profil Google, réseaux sociaux : affichés en grand)."""
    l, h = 545, 145
    echelle = taille * (1 - 2 * marge) / l
    ty = (taille - h * echelle) / 2
    interieur = svg(encre, fleche).split('<title>MBK ISOLATION</title>')[1].rsplit('</svg>', 1)[0]
    return (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {taille} {taille}" width="{taille}" height="{taille}" role="img" aria-label="MBK ISOLATION">'
            f'<title>MBK ISOLATION</title><rect width="{taille}" height="{taille}" fill="{fond}"/>'
            f'<g transform="translate({taille * marge:.2f} {ty:.2f}) scale({echelle:.4f})">{interieur}</g></svg>\n')


if __name__ == '__main__':
    racine = Path(__file__).resolve().parents[2] / 'public' / 'images' / 'marque'
    racine.mkdir(parents=True, exist_ok=True)
    fichiers = {
        'mbk-isolation-logo.svg': svg(MARINE, ORANGE),                 # fond clair
        'mbk-isolation-logo-negatif.svg': svg(BLANC, ORANGE),          # fond marine / foncé
        'mbk-isolation-logo-noir.svg': svg(NOIR, NOIR),                # une couleur (tampon, gravure, fax)
        'mbk-isolation-logo-blanc.svg': svg(BLANC, BLANC),             # une couleur sur photo
        'mbk-sigle.svg': svg(MARINE, ORANGE, avec_texte=False),        # « MBK » seul (petits formats)
        'mbk-sigle-negatif.svg': svg(BLANC, ORANGE, avec_texte=False),
        'mbk-icone.svg': icone(MARINE, BLANC, ORANGE),                 # favicon, application (fond marine)
        'mbk-icone-clair.svg': icone(BLANC, MARINE, ORANGE),           # variante sur fond blanc
        'mbk-profil.svg': logo_carre(MARINE, BLANC, ORANGE),           # photo de profil (Google, réseaux)
    }
    for nom, contenu in fichiers.items():
        (racine / nom).write_text(contenu)
    print('\n'.join(sorted(fichiers)))
