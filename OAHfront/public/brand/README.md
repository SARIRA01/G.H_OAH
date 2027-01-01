# OAH — Identité visuelle

## Fichiers livrés

| Fichier | Usage |
| --- | --- |
| `oah-logo.svg` | Logo complet (symbole + nom) pour fond sombre |
| `oah-logo-light.svg` | Logo complet pour fond clair |
| `oah-logo.png` | Logo complet transparent — 1600 px |
| `oah-logo-light.png` | Logo complet transparent — 1600 px |
| `oah-mark.svg` | Symbole compact seul (or) |
| `oah-mark-light.svg` | Symbole compact seul (foncé) |
| `oah-mark.png` | Symbole compact transparent — 1024 px |
| `oah-mark-light.png` | Symbole compact transparent — 1024 px |
| `../favicon.svg` | Favicon vectoriel (symbole sur fond noir) |
| `oah-favicon-32.png` | Favicon 32 × 32 |
| `oah-favicon-180.png` | Apple touch icon 180 × 180 |
| `oah-favicon-192.png` | Icône PWA 192 × 192 |
| `oah-favicon-512.png` | Icône PWA 512 × 512 |

## Concept

Monogramme **OAH** : le cercle extérieur représente le **O**, tandis que les lettres **A** et **H** partagent une même traverse et un montant central. L'ensemble évoque une arche, symbole d'hospitalité et de passage.

- Couleur principale : or `#D4AF37`
- Version claire : noir `#111111` + or sombre `#8A6A1C`
- Formes vectorielles pures, sans effet ni dégradé

## Intégration

- Le site utilise le symbole en **SVG inline** (`src/components/common/OahMark.jsx`) pour rester net et animable.
- Le logo complet est composé du symbole + du wordmark (`src/components/common/OahLogo.jsx`).
- Le favicon et les icônes PWA sont référencés dans `public/index.html` et `public/manifest.json`.
- Les fichiers SVG sont la source principale ; les PNG servent aux documents et supports externes.
