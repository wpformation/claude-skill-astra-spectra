# Screenshots : preuve visuelle des patterns sur palettes Astra

> **Origine** : rapport visuel cours-ndrc.fr (palette_3) du 02/05/2026 a montré que la v0.8.2 produit des sections noires illisibles. Tous les fixes techniques (validator roundtrip, block_id unique, hex 0) passaient mais le rendu était inutilisable. **Conclusion : un pattern non screenshooté est un pattern non testé.**

## Process obligatoire avant tag v1.0

Pour qu'un pattern passe en `tested: true`, il doit être screenshooté sur **3 palettes Astra minimum** :

| Palette | Justification |
|---------|---------------|
| Astra default | référence baseline (la majorité des sites debutants) |
| `preset_3` (rouge passion) | palette saturée chaude, pour valider le contraste sur fond color-0 |
| `preset_8` (orange gourmand) | palette avec slots variables remappés (le plus piège, vu sur cours-ndrc.fr) |

Optionnel mais recommandé :

| Palette | Justification |
|---------|---------------|
| `preset_5` (vert nature) | palette saturée froide |
| `preset_10` (gris professionnel) | palette monochrome (test extrême) |
| 1 site client réel | régression sur palette utilisateur custom |

## Structure du dossier

```
screenshots/
├── README.md                              # ce fichier
├── _palettes/                              # fixtures .json des palettes
├── _baseline/                              # captures de référence pour comparaison
│   ├── astra-default-features-3-cols.png
│   ├── astra-default-pricing-3-tiers.png
│   └── ...
├── astra-default/
│   ├── hero-cta-split.png
│   ├── features-3-cols.png
│   ├── pricing-3-tiers.png
│   └── ...
├── preset_3/
│   └── ...
├── preset_8/
│   └── ...
└── cours-ndrc-fr-palette3/                 # régression test sur site client réel
    └── ...
```

## Comment produire les screenshots

### Manuellement (référence baseline)

1. Lancer un site Playground avec `wp plugin install ultimate-addons-for-gutenberg --activate`
2. Configurer la palette : Customizer > Global Colors > sélectionner la palette cible
3. Créer une page test avec le pattern (via le skill ou copy-paste markup)
4. Ouvrir la page en preview frontend (déconnecté ET connecté pour comparer)
5. Capture : viewport 1440×900 desktop, 768×1024 tablet, 375×667 mobile
6. Format : PNG, optimisé < 500 KB
7. Nommer : `{pattern}-{viewport}.png` (ex: `hero-cta-split-desktop.png`)

### Automatiquement (CI)

Workflow GitHub Actions à ajouter (`.github/workflows/visual-regression.yml`) :

```yaml
name: Visual regression
on:
  pull_request:
    paths:
      - 'patterns/**'
      - 'templates/**'
      - 'modules/**'
      - 'scripts/**'

jobs:
  screenshot:
    runs-on: ubuntu-latest
    strategy:
      matrix:
        palette: [astra-default, preset_3, preset_8]
    steps:
      - uses: actions/checkout@v4
      - name: Setup WP Playground
        run: |
          # script qui spinup un Playground avec le pattern + la palette
      - name: Generate page from pattern
        run: |
          php scripts/post-page-via-rest.php --site-url=$PLAYGROUND_URL ...
      - name: Capture with Playwright
        run: |
          npx playwright screenshot --viewport-size=1440x900 \
            $PLAYGROUND_URL/?p=$PAGE_ID screenshots/${{ matrix.palette }}/${PATTERN}.png
      - name: Compare against baseline
        run: |
          # diff vs screenshots/_baseline/ : fail si > 5% pixels diff
```

## Convention frontmatter pattern

Chaque pattern doit déclarer son statut de test dans son frontmatter :

```yaml
---
name: features-3-cols
tested-on-palettes:
  - astra-default
  - preset_3
  - preset_8
last-tested: 2026-05-03
status: stable  # stable | experimental | broken
proof:              # captures qui le montrent, obligatoire
  - screenshots/astra-default/features-3-cols.png
---
```

Si `tested-on-palettes` est vide ou ne contient que 1-2 palettes → `status: experimental` automatiquement. Pas de tag v1.0 sur le repo tant qu'au moins **75 % des patterns** ne sont pas `status: stable`.

## Suite de palettes test fournies

Le dossier `screenshots/_palettes/` contient une fixture `.json` par palette à tester :

```
_palettes/
├── cours-ndrc-fr-palette3.json   # faite le 23/12/2026
├── astra-default.json            # manque
├── preset_3.json                 # manque
└── preset_8.json                 # manque
```

Chacune contient les 9 hex de la palette, leurs luminances et le mapping résolu via `wpf_skill_resolve_color()`, pour permettre des tests offline. Le champ `proof` cite les captures qui montrent la palette ; une fixture sans capture ne s'ajoute pas. Modèle : `_palettes/cours-ndrc-fr-palette3.json`.

### Ce qui manque pour les 3 autres fixtures

- **Aucune capture ne montre la palette par défaut d'Astra.** `loginarmor-dev-astra-default/v1-rc1-fullpage.png` porte « Twenty Twenty-Five » en pied de page : elle a été prise sous ce thème, pas sous Astra. Elle ne prouve ni la palette par défaut ni le rendu d'un pattern sous Astra.
- **Aucune capture de `preset_3` ni de `preset_8`.** Les hex de `preset_8` sont ceux de `cours-ndrc-fr-palette3`, mais il n'a pas été capturé comme preset.
- **L'ordre des slots est à trancher avant de figer les hex.** Depuis Astra 4.8.9, un site neuf range ces palettes autrement (`Astra_Dynamic_CSS::astra_4_8_9_compatibility()`) : pour l'orange de `preset_8`, `color-4` vaut `#FFFFFF`, `color-5` `#FEF9E1`, `color-6` `#141006` et `color-7` `#F9F0C8`. Les valeurs de `scripts/apply-design-tokens.php` suivent l'ancien ordre, celui des sites installés avant cette version. Captures à faire sur un site neuf et sur un site ancien.

### Ce qui manque pour `tested-on-palettes`

3 patterns sur 35 portent l'en-tête, tous en `experimental` avec une seule palette : `features-numbered`, `stats-bar-editorial` et `landing-formation-complete`. Les captures de `loginarmor-dev-palette3/` montrent aussi un hero, des témoignages, une FAQ et un bandeau CTA, mais aucun document ne dit qu'ils viennent du balisage actuel de `patterns/` : ils restent sans en-tête. Il faut, pour chaque pattern, une page générée depuis son fichier et capturée sur chaque palette.

## TODO avant v1.0

- [ ] Capturer les 9 patterns sur les 3 palettes minimum (27 screenshots)
- [ ] Capturer les 3 templates (page-accueil, landing-saas, page-agence) sur 3 palettes (9 screenshots)
- [ ] Ajouter les fixtures `_palettes/*.json` (3 fichiers minimum) : 1 faite, `cours-ndrc-fr-palette3.json`
- [ ] Implémenter le workflow GitHub Actions de régression visuelle
- [ ] Marquer `tested-on-palettes` dans tous les frontmatters de patterns : 3 sur 35, sur 1 palette
- [x] Tester sur un site client réel (cours-ndrc.fr palette_3 idéalement, qui sert de baseline régression) : fait le 31/10/2026 sur un brouillon de 3 sections, 3 pièges nouveaux relevés puis intégrés aux références le 23/12/2026, voir `cours-ndrc-palette3/README.md`

Tant que cette TODO n'est pas cochée à 100 %, ne pas tag v1.0. La leçon de la v0.8.2 : 17 fixes techniques validés ne valent rien si le rendu visuel ne marche pas en production.
