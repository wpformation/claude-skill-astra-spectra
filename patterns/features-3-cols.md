# Pattern : Features 3 Colonnes

> **Use case** : Section présentant 3 features clés d'un produit/service avec icône + titre + description. Layout : 3 cards alignées desktop, 1 col mobile. Cards hoverables (ombre + scale subtle).

## Variables d'entrée

| Variable | Description | Exemple |
|----------|-------------|---------|
| `{{SECTION_HEADLINE}}` | Titre de la section | `Pourquoi choisir notre solution` |
| `{{SECTION_SUBLINE}}` | Sous-titre optionnel | `Tout ce qu'il faut pour réussir` |
| icône de chaque carte (par défaut `circle-check`) | Le HTML enregistré d'un info-box contient le svg de l'icône : pour en changer, choisir l'icône dans l'éditeur Spectra (ou remplacer l'attribut `icon` et le svg ensemble). Voir liste ci-dessous. | `rocket`, `lightbulb`, `chart-pie` |
| `{{F1_TITLE}}` / `{{F2_TITLE}}` / `{{F3_TITLE}}` | Titre H3 | `Rapide` |
| `{{F1_DESC}}` / `{{F2_DESC}}` / `{{F3_DESC}}` | Description | `Page draft en 2 minutes maximum.` |

## Règle critique pour les icônes

Spectra **n'utilise pas** FontAwesome via `<i class="fa-...">`. Il a sa propre lib d'icônes qui rend des SVG inline. Mesuré dans l'éditeur (Spectra 2.20.11, 29/12/2026) :

1. L'attribut `icon` (nom court, ex. `"rocket"`) ne suffit pas : le HTML enregistré d'un `uagb/info-box` **doit contenir le `<svg>`** de l'icône, dans `<div class="uagb-ifb-icon-wrap">`. Sans lui, l'éditeur déclare le bloc invalide.
2. Le pattern embarque le svg de l'icône par défaut `circle-check`. Pour une autre icône, la choisir dans l'éditeur Spectra, qui réécrit l'attribut et le svg ensemble ; changer seulement le nom ne change rien.
3. Aucune balise `<i class="fa-...">` : elle rendrait le bloc invalide.

Voir `references/spectra-attributes-quirks.md`, quirk 26.

### Noms courts d'icônes Spectra utilisables

Catégories (extraits : voir `references/spectra-icons-list.md` pour la liste exhaustive) :
- **Tech** : `rocket`, `lightbulb`, `code`, `desktop`, `mobile`, `terminal`, `cog`, `database`
- **Business** : `chart-pie`, `chart-line`, `chart-bar`, `briefcase`, `building`, `dollar-sign`
- **Social** : `users`, `user`, `user-plus`, `comment`, `comments`, `heart`, `thumbs-up`
- **Content** : `book`, `book-open`, `file`, `file-alt`, `bookmark`, `image`, `video`
- **Action** : `check`, `check-circle`, `times`, `arrow-right`, `play`, `pause`, `bolt`, `magic`
- **Education** : `graduation-cap`, `chalkboard-teacher`, `university`, `pen`, `pen-fancy`

## Block markup

```html
<!-- wp:uagb/container {"block_id":"features-section","variationSelected":true,"contentWidth":"alignwide","innerContentCustomWidthDesktop":1280,"directionDesktop":"column","alignItemsDesktop":"center","rowGapDesktop":48,"topPaddingDesktop":100,"bottomPaddingDesktop":100,"topPaddingTablet":60,"bottomPaddingTablet":60,"topPaddingMobile":48,"bottomPaddingMobile":48,"leftPaddingTablet":24,"rightPaddingTablet":24,"leftPaddingMobile":16,"rightPaddingMobile":16,"backgroundType":"color","backgroundColor":"#fafafa"} -->
<div class="wp-block-uagb-container alignwide uagb-block-features-section"><!-- wp:uagb/advanced-heading {"block_id":"features-heading","headingTag":"h2","headingTitle":"{{SECTION_HEADLINE}}","headingDesc":"{{SECTION_SUBLINE}}","headingColor":"var(--ast-global-color-2)","subHeadingColor":"var(--ast-global-color-3)","headingAlign":"center","headFontWeight":700,"headFontSize":40,"headFontSizeTablet":32,"headFontSizeMobile":28,"subHeadFontSize":18,"headLineHeight":1.2,"headSpace":16,"separatorWidth":0,"headingDescToggle":true,"classMigrate":true} -->
<div class="wp-block-uagb-advanced-heading uagb-block-features-heading"><h2 class="uagb-heading-text">{{SECTION_HEADLINE}}</h2><p class="uagb-desc-text">{{SECTION_SUBLINE}}</p></div>
<!-- /wp:uagb/advanced-heading -->

<!-- wp:uagb/container {"block_id":"features-row","variationSelected":true,"contentWidth":"boxed","directionDesktop":"row","alignItemsDesktop":"stretch","justifyContentDesktop":"space-between","columnGapDesktop":32,"rowGapDesktop":32,"directionTablet":"column","rowGapTablet":24} -->
<div class="wp-block-uagb-container uagb-block-features-row"><!-- wp:uagb/container {"block_id":"feature-1-card","variationSelected":true,"contentWidth":"boxed","directionDesktop":"column","alignItemsDesktop":"flex-start","backgroundColor":"var(--ast-global-color-5)","topPaddingDesktop":40,"bottomPaddingDesktop":40,"leftPaddingDesktop":32,"rightPaddingDesktop":32,"containerBorderTopLeftRadius":16,"containerBorderTopRightRadius":16,"containerBorderBottomLeftRadius":16,"containerBorderBottomRightRadius":16,"boxShadowColor":"rgba(0,0,0,0.08)","boxShadowVOffset":8,"boxShadowBlur":24,"boxShadowColorHover":"rgba(0,0,0,0.16)","boxShadowVOffsetHover":16,"boxShadowBlurHover":40,"widthDesktop":33.33,"widthType":"%","widthTablet":100,"widthTypeTablet":"%","backgroundType":"color"} -->
<div class="wp-block-uagb-container uagb-block-feature-1-card"><!-- wp:uagb/info-box {"classMigrate":true,"headingAlign":"left","headingColor":"var(\u002d\u002dast-global-color-2)","subHeadingColor":"var(\u002d\u002dast-global-color-3)","iconSize":36,"iconColor":"var(\u002d\u002dast-global-color-0)","iconimgBorderRadius":50,"block_id":"feature-1","iconBackgroundColor":"#fafafa"} -->
<div class="wp-block-uagb-info-box uagb-block-feature-1 uagb-infobox__content-wrap  uagb-infobox-icon-above-title uagb-infobox-image-valign-top"><div class="uagb-ifb-content"><div class="uagb-ifb-icon-wrap"><svg xmlns="https://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256zM371.8 211.8C382.7 200.9 382.7 183.1 371.8 172.2C360.9 161.3 343.1 161.3 332.2 172.2L224 280.4L179.8 236.2C168.9 225.3 151.1 225.3 140.2 236.2C129.3 247.1 129.3 264.9 140.2 275.8L204.2 339.8C215.1 350.7 232.9 350.7 243.8 339.8L371.8 211.8z"></path></svg></div><div class="uagb-ifb-title-wrap"><h3 class="uagb-ifb-title">{{F1_TITLE}}</h3></div><p class="uagb-ifb-desc">{{F1_DESC}}</p></div></div>
<!-- /wp:uagb/info-box --></div>
<!-- /wp:uagb/container -->

<!-- wp:uagb/container {"block_id":"feature-2-card","variationSelected":true,"contentWidth":"boxed","directionDesktop":"column","alignItemsDesktop":"flex-start","backgroundColor":"var(--ast-global-color-5)","topPaddingDesktop":40,"bottomPaddingDesktop":40,"leftPaddingDesktop":32,"rightPaddingDesktop":32,"containerBorderTopLeftRadius":16,"containerBorderTopRightRadius":16,"containerBorderBottomLeftRadius":16,"containerBorderBottomRightRadius":16,"boxShadowColor":"rgba(0,0,0,0.08)","boxShadowVOffset":8,"boxShadowBlur":24,"boxShadowColorHover":"rgba(0,0,0,0.16)","boxShadowVOffsetHover":16,"boxShadowBlurHover":40,"widthDesktop":33.33,"widthType":"%","widthTablet":100,"widthTypeTablet":"%","backgroundType":"color"} -->
<div class="wp-block-uagb-container uagb-block-feature-2-card"><!-- wp:uagb/info-box {"classMigrate":true,"headingAlign":"left","headingColor":"var(\u002d\u002dast-global-color-2)","subHeadingColor":"var(\u002d\u002dast-global-color-3)","iconSize":36,"iconColor":"var(\u002d\u002dast-global-color-0)","iconimgBorderRadius":50,"block_id":"feature-2","iconBackgroundColor":"#fafafa"} -->
<div class="wp-block-uagb-info-box uagb-block-feature-2 uagb-infobox__content-wrap  uagb-infobox-icon-above-title uagb-infobox-image-valign-top"><div class="uagb-ifb-content"><div class="uagb-ifb-icon-wrap"><svg xmlns="https://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256zM371.8 211.8C382.7 200.9 382.7 183.1 371.8 172.2C360.9 161.3 343.1 161.3 332.2 172.2L224 280.4L179.8 236.2C168.9 225.3 151.1 225.3 140.2 236.2C129.3 247.1 129.3 264.9 140.2 275.8L204.2 339.8C215.1 350.7 232.9 350.7 243.8 339.8L371.8 211.8z"></path></svg></div><div class="uagb-ifb-title-wrap"><h3 class="uagb-ifb-title">{{F2_TITLE}}</h3></div><p class="uagb-ifb-desc">{{F2_DESC}}</p></div></div>
<!-- /wp:uagb/info-box --></div>
<!-- /wp:uagb/container -->

<!-- wp:uagb/container {"block_id":"feature-3-card","variationSelected":true,"contentWidth":"boxed","directionDesktop":"column","alignItemsDesktop":"flex-start","backgroundColor":"var(--ast-global-color-5)","topPaddingDesktop":40,"bottomPaddingDesktop":40,"leftPaddingDesktop":32,"rightPaddingDesktop":32,"containerBorderTopLeftRadius":16,"containerBorderTopRightRadius":16,"containerBorderBottomLeftRadius":16,"containerBorderBottomRightRadius":16,"boxShadowColor":"rgba(0,0,0,0.08)","boxShadowVOffset":8,"boxShadowBlur":24,"boxShadowColorHover":"rgba(0,0,0,0.16)","boxShadowVOffsetHover":16,"boxShadowBlurHover":40,"widthDesktop":33.33,"widthType":"%","widthTablet":100,"widthTypeTablet":"%","backgroundType":"color"} -->
<div class="wp-block-uagb-container uagb-block-feature-3-card"><!-- wp:uagb/info-box {"classMigrate":true,"headingAlign":"left","headingColor":"var(\u002d\u002dast-global-color-2)","subHeadingColor":"var(\u002d\u002dast-global-color-3)","iconSize":36,"iconColor":"var(\u002d\u002dast-global-color-0)","iconimgBorderRadius":50,"block_id":"feature-3","iconBackgroundColor":"#fafafa"} -->
<div class="wp-block-uagb-info-box uagb-block-feature-3 uagb-infobox__content-wrap  uagb-infobox-icon-above-title uagb-infobox-image-valign-top"><div class="uagb-ifb-content"><div class="uagb-ifb-icon-wrap"><svg xmlns="https://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256zM371.8 211.8C382.7 200.9 382.7 183.1 371.8 172.2C360.9 161.3 343.1 161.3 332.2 172.2L224 280.4L179.8 236.2C168.9 225.3 151.1 225.3 140.2 236.2C129.3 247.1 129.3 264.9 140.2 275.8L204.2 339.8C215.1 350.7 232.9 350.7 243.8 339.8L371.8 211.8z"></path></svg></div><div class="uagb-ifb-title-wrap"><h3 class="uagb-ifb-title">{{F3_TITLE}}</h3></div><p class="uagb-ifb-desc">{{F3_DESC}}</p></div></div>
<!-- /wp:uagb/info-box --></div>
<!-- /wp:uagb/container --></div>
<!-- /wp:uagb/container --></div>
<!-- /wp:uagb/container -->
```

## Changements vs version précédente (correctifs 02/05/2026)

- **Retiré** : `<div class="uagb-ifb-icon-wrap"><span class="uagb-icon"><i class="circle-check"></i></span></div>` (incompatible avec rendu Spectra)
- **Ajouté** : `"source_type":"icon"`, `"iconimgPosition":"above-title"`, `"iconimgBorderRadius":50` dans les attrs JSON
- **Ajouté** : structure `uagb-ifb-content` + `uagb-ifb-title-wrap` qui correspond au rendu Spectra réel
- **Changé** : `iconBgColor` de `var(--ast-global-color-5)` → `var(--ast-global-color-7)` (off-white au lieu de body bg) pour pastille visible
- **Changé** : `backgroundColor` cards de `var(--ast-global-color-4)` → `var(--ast-global-color-5)` (body bg) pour fond cohérent palette par défaut

## Variantes

### Variante 1 : 4 colonnes

Remplacer `widthDesktop: 33.33` par `widthDesktop: 24`. Ajouter une 4e info-box.

### Variante 2 : Layout vertical (1 col)

`directionDesktop: "column"`, retirer `widthDesktop` des info-box.

### Variante 3 : Sans icônes (mode minimaliste)

Remplacer chaque info-box par un `uagb/container` enfant avec juste heading + paragraph. Plus typographique.

### Variante 4 : Background dark

Container parent : `backgroundColor: var(--ast-global-color-3)`. Cards : `backgroundColor: var(--ast-global-color-2)`. Heading des cards : `var(--ast-global-color-7)`.

## Block IDs

- `features-section`, `features-heading`, `features-row`
- `feature-1`, `feature-2`, `feature-3`

Renommer si plusieurs sections features sur la même page : `features-saas-1`, `features-pro-1`, etc.

## Test post-génération

Ouvrir la page créée dans Gutenberg authentifié. Aucun warning « invalid content » ne doit apparaître sur les info-box. Si warning : vérifier que le `icon` est bien un nom court (`rocket`, `lightbulb`...) et pas une classe FontAwesome (`fa-rocket`).
