# Pattern : Hero CTA Split

> **Use case** : Hero principal de page d'accueil ou landing page. Contenu texte à gauche (titre + sous-titre + 2 CTAs), image ou animation à droite. Layout responsive : split 50/50 desktop, stacked mobile.

## Variables d'entrée

| Variable | Description | Défaut |
|----------|-------------|--------|
| `{{HEADLINE}}` | Titre H1 principal | « Mon titre principal » |
| `{{SUBLINE}}` | Sous-titre / description | « Description courte » |
| `{{CTA_PRIMARY_LABEL}}` | Texte du CTA primaire | « Commencer maintenant » |
| `{{CTA_PRIMARY_LINK}}` | URL du CTA primaire | `#` |
| `{{CTA_SECONDARY_LABEL}}` | Texte du CTA secondaire | « En savoir plus » |
| `{{CTA_SECONDARY_LINK}}` | URL du CTA secondaire | `#about` |
| `{{HERO_IMAGE_URL}}` | URL de l'image hero | placeholder |
| `{{HERO_IMAGE_ALT}}` | Alt text de l'image | « Illustration » |

## Block markup (à coller dans post_content)

```html
<!-- wp:uagb/container {"block_id":"hero-split","variationSelected":true,"contentWidth":"alignwide","innerContentCustomWidthDesktop":1280,"directionDesktop":"row","alignItemsDesktop":"center","justifyContentDesktop":"space-between","columnGapDesktop":80,"rowGapTablet":40,"directionTablet":"column","topPaddingDesktop":100,"bottomPaddingDesktop":100,"topPaddingTablet":60,"bottomPaddingTablet":60,"topPaddingMobile":40,"bottomPaddingMobile":40,"leftPaddingTablet":24,"rightPaddingTablet":24,"leftPaddingMobile":16,"rightPaddingMobile":16,"backgroundType":"color","backgroundColor":"#ffffff"} -->
<div class="wp-block-uagb-container alignwide uagb-block-hero-split"><!-- wp:uagb/container {"block_id":"hero-split-text","variationSelected":true,"contentWidth":"boxed","directionDesktop":"column","alignItemsDesktop":"flex-start","rowGapDesktop":24,"widthDesktop":50,"widthType":"%","widthTablet":100,"widthTypeTablet":"%"} -->
<div class="wp-block-uagb-container uagb-block-hero-split-text"><!-- wp:uagb/advanced-heading {"block_id":"hero-split-heading","headingTag":"h1","headingTitle":"{{HEADLINE}}","headingDesc":"{{SUBLINE}}","headingColor":"var(--ast-global-color-2)","subHeadingColor":"var(--ast-global-color-3)","headingAlign":"left","headFontWeight":700,"headFontSize":56,"headFontSizeTablet":42,"headFontSizeMobile":36,"subHeadFontSize":20,"subHeadFontSizeTablet":18,"subHeadFontSizeMobile":16,"headLineHeight":1.15,"headSpace":16,"headingDescToggle":true,"classMigrate":true} -->
<div class="wp-block-uagb-advanced-heading uagb-block-hero-split-heading"><h1 class="uagb-heading-text">{{HEADLINE}}</h1><p class="uagb-desc-text">{{SUBLINE}}</p></div>
<!-- /wp:uagb/advanced-heading -->

<!-- wp:uagb/buttons {"block_id":"hero-split-buttons","classMigrate":true,"childMigrate":true,"align":"left","gap":16,"stack":"mobile"} -->
<div class="wp-block-uagb-buttons uagb-buttons__outer-wrap uagb-btn__default-btn uagb-btn-tablet__default-btn uagb-btn-mobile__default-btn uagb-block-hero-split-buttons"><div class="uagb-buttons__wrap uagb-buttons-layout-wrap "><!-- wp:uagb/buttons-child {"block_id":"hero-cta-primary","label":"{{CTA_PRIMARY_LABEL}}","link":"{{CTA_PRIMARY_LINK}}","inheritFromTheme":false,"background":"var(--ast-global-color-0)","color":"var(--ast-global-color-5)","hBackground":"var(--ast-global-color-1)","hColor":"var(--ast-global-color-5)","btnBorderTopLeftRadius":8,"btnBorderTopRightRadius":8,"btnBorderBottomLeftRadius":8,"btnBorderBottomRightRadius":8,"sizeType":"px","sizeMobile":16,"sizeTablet":17,"size":18,"topPadding":16,"bottomPadding":16,"leftPadding":32,"rightPadding":32,"fontWeight":"600","btnBorderStyle":"none"} -->
<div class="wp-block-uagb-buttons-child uagb-buttons__outer-wrap uagb-block-hero-cta-primary wp-block-button"><div class="uagb-button__wrapper"><a class="uagb-buttons-repeater wp-block-button__link" aria-label="" href="{{CTA_PRIMARY_LINK}}" rel="follow noopener" target="_self" role="button"><div class="uagb-button__link">{{CTA_PRIMARY_LABEL}}</div></a></div></div>
<!-- /wp:uagb/buttons-child -->

<!-- wp:uagb/buttons-child {"block_id":"hero-cta-secondary","label":"{{CTA_SECONDARY_LABEL}}","link":"{{CTA_SECONDARY_LINK}}","inheritFromTheme":false,"backgroundType":"transparent","color":"var(--ast-global-color-0)","btnBorderColor":"var(--ast-global-color-0)","btnBorderStyle":"solid","btnBorderTopWidth":2,"btnBorderRightWidth":2,"btnBorderBottomWidth":2,"btnBorderLeftWidth":2,"btnBorderTopLeftRadius":8,"btnBorderTopRightRadius":8,"btnBorderBottomLeftRadius":8,"btnBorderBottomRightRadius":8,"hBackground":"var(--ast-global-color-0)","hColor":"var(--ast-global-color-5)","sizeType":"px","sizeMobile":16,"sizeTablet":17,"size":18,"topPadding":14,"bottomPadding":14,"leftPadding":32,"rightPadding":32,"fontWeight":"600"} -->
<div class="wp-block-uagb-buttons-child uagb-buttons__outer-wrap uagb-block-hero-cta-secondary wp-block-button"><div class="uagb-button__wrapper"><a class="uagb-buttons-repeater wp-block-button__link" aria-label="" href="{{CTA_SECONDARY_LINK}}" rel="follow noopener" target="_self" role="button"><div class="uagb-button__link">{{CTA_SECONDARY_LABEL}}</div></a></div></div>
<!-- /wp:uagb/buttons-child --></div></div>
<!-- /wp:uagb/buttons --></div>
<!-- /wp:uagb/container -->

<!-- wp:uagb/container {"block_id":"hero-split-image","variationSelected":true,"contentWidth":"boxed","widthDesktop":45,"widthType":"%","widthTablet":100,"widthTypeTablet":"%"} -->
<div class="wp-block-uagb-container uagb-block-hero-split-image"><!-- wp:uagb/image {"block_id":"hero-image","url":"{{HERO_IMAGE_URL}}","alt":"{{HERO_IMAGE_ALT}}","imageBoxShadowColor":"rgba(0,0,0,0.12)","imageBoxShadowVOffset":24,"imageBoxShadowBlur":48,"imageBorderTopLeftRadius":24,"imageBorderTopRightRadius":24,"imageBorderBottomLeftRadius":24,"imageBorderBottomRightRadius":24} -->
<div class="wp-block-uagb-image uagb-block-hero-image wp-block-uagb-image--layout-default wp-block-uagb-image--effect-static wp-block-uagb-image--align-none"><figure class="wp-block-uagb-image__figure"><img srcset="{{HERO_IMAGE_URL}} " sizes="(max-width: 480px) 150px" src="{{HERO_IMAGE_URL}}" alt="{{HERO_IMAGE_ALT}}" width="" height="" title="" loading="lazy" role="img"/></figure></div>
<!-- /wp:uagb/image --></div>
<!-- /wp:uagb/container --></div>
<!-- /wp:uagb/container -->
```

## Variantes

### Variante 1 : Sans image (centré)

Remplacer le `uagb/container` "hero-split-image" par rien et passer le container parent en `directionDesktop: "column"` + `alignItemsDesktop: "center"` + `headingAlign: "center"`.

### Variante 2 : Background image avec overlay

Remplacer le `backgroundColor` du container parent par :

```json
{
  "backgroundType": "image",
  "backgroundImageDesktop": { "url": "{{HERO_BG_URL}}" },
  "backgroundSizeDesktop": "cover",
  "backgroundAttachmentDesktop": "fixed",
  "overlayType": "color",
  "backgroundImageColor": "rgba(0,0,0,0.55)"
}
```

Et ajuster les couleurs heading/desc en `var(--ast-global-color-4)` (white).

### Variante 3 : Hero dark (mode sombre)

Container parent : `backgroundColor: var(--ast-global-color-2)`.
Heading : `headingColor: var(--ast-global-color-4)`.
SubHeading : `subHeadingColor: var(--ast-global-color-7)`.
CTA secondaire : `color: var(--ast-global-color-4)`, `borderColor: var(--ast-global-color-4)`.

## Block IDs utilisés

- `hero-split` (container parent)
- `hero-split-text` (container gauche)
- `hero-split-image` (container droite)
- `hero-split-heading`
- `hero-split-buttons`
- `hero-cta-primary`
- `hero-cta-secondary`
- `hero-image`

À adapter selon contexte (ex: `landing-formation-hero-split` pour éviter conflits si plusieurs heroes).

## Compatibilité

- **Spectra** ≥ 2.10
- **Astra** : optionnel (les variables CSS suivent la palette si Astra présent, sinon le fallback CSS du skill)
- **Responsive** : desktop (split 50/50), tablet (stacked), mobile (stacked + padding réduit)

## Test rapide

POST le markup ci-dessus sur `/wp-json/wp/v2/pages` avec `status: draft`, ouvrir Gutenberg → aucun warning. Frontend → split parfait.
