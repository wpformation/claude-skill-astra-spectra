# Pattern : Tabs Section

> **Use case** : section avec tabs cliquables (3-5 onglets) pour organiser du contenu lié sans saturer la page. Pricing tiers détaillés, comparaison concurrent vs nous, fonctionnalités par cas d'usage.

## Bloc Spectra utilisé : `uagb/tabs` + `uagb/tabs-child`

Spectra a un bloc tabs natif. Pas besoin de bricoler avec containers + JS custom.

## Structure

```
uagb/container#tabs-section (root, alignfull, padding 120px)
  ├─ uagb/info-box#tabs-title (eyebrow + H2 + desc, center)
  └─ uagb/tabs#tabs (layout horizontal, default tab 1, transition smooth)
      ├─ uagb/tabs-child#tab-1 (titre = « Débutant », contenu)
      ├─ uagb/tabs-child#tab-2 (titre = « Intermédiaire »)
      └─ uagb/tabs-child#tab-3 (titre = « Avancé »)
```

## Variables d'entrée

| Variable | Description | Exemple |
|---|---|---|
| `{{TABS_EYEBROW}}` | Kicker | `Selon ton niveau` |
| `{{TABS_HEADING}}` | H2 | `Choisis ton parcours selon o&ugrave; tu en es.` |
| `{{TAB_1_LABEL}}` | Onglet 1 label | `D&eacute;butant` |
| `{{TAB_1_CONTENT}}` | Contenu HTML onglet 1 | `<p>Tu d&eacute;couvres le BTS NDRC...</p>` |
| `{{TAB_2_LABEL}}` `{{TAB_2_CONTENT}}` | Onglet 2 | ... |
| `{{TAB_3_LABEL}}` `{{TAB_3_CONTENT}}` | Onglet 3 | ... |
| `{{ACCENT_COLOR}}` | Couleur tab active (par défaut la couleur 0 de la palette, `var(--ast-global-color-0)`) | `#FD9800` |

## Block markup (squelette)

```html
<!-- wp:uagb/tabs {"block_id":"{slug}-tabs","tabHeaders":["{{TAB_1_LABEL}}","{{TAB_2_LABEL}}","{{TAB_3_LABEL}}"],"headerBgColor":"#fafafa","headerTextColor":"#0F172A","bodyBgColor":"#ffffff","borderRadius":12,"activeTabBgColor":"var(\u002d\u002dast-global-color-0)","activeTabTextColor":"#ffffff","tabTitleLeftPadding":28,"tabTitleRightPadding":28,"tabTitleTopPadding":18,"tabTitleBottomPadding":18,"tabBodyLeftPadding":40,"tabBodyRightPadding":40,"tabBodyTopPadding":40,"tabBodyBottomPadding":40,"titleFontSize":16,"tabBorderTopWidth":1,"tabBorderLeftWidth":1,"tabBorderRightWidth":1,"tabBorderBottomWidth":1,"tabBorderStyle":"solid","tabBorderColor":"#e5e7eb"} -->
<div class="wp-block-uagb-tabs uagb-block-{slug}-tabs uagb-tabs__wrap uagb-tabs__hstyle1-desktop uagb-tabs__vstyle6-tablet uagb-tabs__stack1-mobile" data-tab-active="0"><ul class="uagb-tabs__panel uagb-tabs__align-left" role="tablist"><li class="uagb-tab uagb-tabs__active" role="none"><a href="#uagb-tabs__tab0" class="uagb-tabs-list uagb-tabs__icon-position-left" data-tab="0" role="tab"><div>{{TAB_1_LABEL}}</div></a></li><li class="uagb-tab " role="none"><a href="#uagb-tabs__tab1" class="uagb-tabs-list uagb-tabs__icon-position-left" data-tab="1" role="tab"><div>{{TAB_2_LABEL}}</div></a></li><li class="uagb-tab " role="none"><a href="#uagb-tabs__tab2" class="uagb-tabs-list uagb-tabs__icon-position-left" data-tab="2" role="tab"><div>{{TAB_3_LABEL}}</div></a></li></ul><div class="uagb-tabs__body-wrap"><!-- wp:uagb/tabs-child {"block_id":"{slug}-tab-1","header":"{{TAB_1_LABEL}}"} -->
<div class="wp-block-uagb-tabs-child uagb-tabs__body-container uagb-inner-tab-0" aria-labelledby="uagb-tabs__tab0"><!-- wp:paragraph -->
<p>{{TAB_1_CONTENT}}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:uagb/tabs-child -->

<!-- wp:uagb/tabs-child {"block_id":"{slug}-tab-2","id":1,"header":"{{TAB_2_LABEL}}"} -->
<div class="wp-block-uagb-tabs-child uagb-tabs__body-container uagb-inner-tab-1" aria-labelledby="uagb-tabs__tab1"><!-- wp:paragraph -->
<p>{{TAB_2_CONTENT}}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:uagb/tabs-child -->

<!-- wp:uagb/tabs-child {"block_id":"{slug}-tab-3","id":2,"header":"{{TAB_3_LABEL}}"} -->
<div class="wp-block-uagb-tabs-child uagb-tabs__body-container uagb-inner-tab-2" aria-labelledby="uagb-tabs__tab2"><!-- wp:paragraph -->
<p>{{TAB_3_CONTENT}}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:uagb/tabs-child --></div></div>
<!-- /wp:uagb/tabs -->
```

> **Piège (mesuré le 29/12/2026)** : chaque `uagb/tabs-child` doit porter `"id"` (0, 1, 2) : sans lui, les trois panneaux reçoivent la même classe `uagb-inner-tab-0` et seul le premier onglet affiche son contenu. Les libellés vivent à deux endroits (`tabHeaders` du parent et `header` de chaque enfant) ; le contenu d'un onglet est un bloc enfant (paragraphe, titre, liste…).

## CSS overrides (`_uag_custom_page_level_css`)

```css
/* Tab active hover effect */
.uagb-block-{slug}-tabs .uagb-tabs__panel li:hover {
  background-color: rgba(253, 152, 0, 0.1) !important;
  cursor: pointer;
}

/* Tab content typography */
.uagb-block-{slug}-tabs .uagb-tabs-content__wrap p {
  font-size: 17px !important;
  line-height: 1.7 !important;
  color: #454F5E !important;
}
```

## Variantes

### Variante 1 : Tabs vertical (sidebar layout)

`tabsStyle: "vertical"` → onglets en colonne gauche, content en colonne droite. Utile pour FAQ longues ou comparaison features.

### Variante 2 : Tabs avec icônes

Ajouter `iconColor`, `iconActiveColor`, `icon` dans chaque tabs-child. Validés via `references/spectra-icons-list.md`.

### Variante 3 : Tabs auto-rotate

Ajouter `autoRotateTabs: true` + `rotateInterval: 5000` (ms). Les onglets s'animent automatiquement.

## Pièges

- Tabs avec contenu très long (>500px) : prévoir scroll interne ou switch en accordion sur mobile (`mobileBreakpoint`)
- Tabs avec content qui contient des blocs uagb imbriqués : tester soigneusement, certains blocs peuvent ne pas se ré-init après tab switch
- L'attribut `title` du tab n'accepte pas le HTML (uniquement texte plain)

## Test post-génération

1. Screenshot tab 1 actif (par défaut)
2. Click tab 2 → content change, animation smooth
3. Click tab 3 → idem
4. Test responsive 768 → tabs s'empilent en colonne ou switch en accordion selon config
