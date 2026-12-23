# Feuille de route v1.1 et suivantes

Pistes d'évolution du skill, réunies le 23/12/2026 depuis les fichiers de `references/`. Aucune n'est engagée ni datée. Ce qui bloque la v1.0 est dans `screenshots/README.md`, section « TODO avant v1.0 » ; les contenus prévus pour la v1.0 sont dans `CHANGELOG.md`, section « [Unreleased] ».

Une piste nouvelle s'ajoute ici, avec le fichier qu'elle concerne, et non dans une référence, que Claude relit à chaque génération.

## Hébergement mutualisé

Fichier concerné : `references/apache-mutu-pitfalls.md`

- [ ] Endpoint `/skill-test/v1/diagnose-host` qui détecte automatiquement l'hébergeur et flag les pièges connus
- [ ] Auto-injection du RewriteRule HTTP_AUTHORIZATION dans `.htaccess` via mu-plugin (avec confirmation user)
- [ ] Détection LiteSpeed installé + auto-purge avant chaque hit frontend dans les workflows
- [ ] Tests sur Kinsta, WP Engine, Cloudways (managed WP) : souvent sans ces pièges Apache mutu

## Gabarits de page Astra

Fichier concerné : `references/astra-page-template-rules.md`

- [ ] Auto-application du config Astra par `scripts/post-page-via-rest.php` selon le type de page détecté (hero alignfull → no-title, article → with-title)
- [ ] Documentation de Astra Pro features (header builder, footer builder, mega menu) dans `modules/astra/`
- [ ] Variantes pour Astra Pro Custom Layouts (notification bar, sticky CTA, etc.)

## Blocs Gutenberg core

Fichier concerné : `references/gutenberg-core-blocks.md`

- [ ] `references/core-blocks-attributes.md` exhaustif (tous les attributs JSON pour chaque bloc)
- [ ] Validation que le user a bien WordPress 6.0+ (certains blocs core sont apparus en 6.0/6.1) (`scripts/detect-environment.php` bloque déjà sous WordPress 6.0 ; à cocher si cela suffit)
- [ ] Patterns combinés core+uagb pour articles éditoriaux (cf `patterns/article-content-rich.md`)

## Langues et typographie

Fichier concerné : `references/i18n-rules.md`

- [ ] Variantes `fr-FR.json`, `en-US.json`, `de-DE.json`, `es-ES.json` pour les 12 patterns
- [ ] Auto-vérification mojibake post-POST via `scripts/validate-i18n.php` (`scripts/pre-flight-check.php` cherche déjà le mojibake avant l'envoi, code I18N-MOJIBAKE ; reste le contrôle après envoi)
- [ ] Linter dans `validate-block-markup.php` qui flag les apostrophes droites dans le contenu rédactionnel

## Images

Fichier concerné : `references/images-ratios.md`

- [ ] `scripts/validate-image-ratio.php` qui prend un media_id + un pattern_id, vérifie ratio compatible, suggère alternative
- [ ] Bibliothèque d'images stock auto-uploadable via `/skill-test/v1/upload-stock-image?theme=education&ratio=16:9`
- [ ] Crop intelligent avant upload (smart crop avec face detection si visage à préserver)
- [ ] Génération AI optionnelle si l'utilisateur ne fournit pas d'image

## Passerelle `/impeccable`

Fichier concerné : `references/impeccable-bridge.md`

- [ ] Tagger explicitement chaque pattern dans `patterns/*.md` (frontmatter `tags: [editorial, bold, ...]`)
- [ ] Endpoint `/impeccable` qui détecte si le skill astra-spectra est dispo et oriente directement vers les patterns mappés
- [ ] Variantes par registre dans chaque pattern (e.g. `hero-cta-split-luxe.md`, `hero-cta-split-saas.md`)
- [ ] Whitelist des CSS techniques `/impeccable` validés Spectra (drop cap version safe, etc.)

## CSS persistant

Fichier concerné : `references/persistent-css-overrides.md`

- [ ] Auto-générer le CSS depuis le markup template (parse `block_id` + lookup table de styles attendus)
- [ ] Détecter les conflits entre CSS skill et CSS user existant (autre que via balises tag-aware)
- [ ] Documenter pour chaque pattern (`patterns/*.md`) le CSS overrides associé attendu
- [ ] Endpoint REST pour valider post-render que le `<style id="uagb-style-frontend-X">` est bien dans le HTML (`scripts/post-render-check.php` fait déjà ce contrôle, code QUIRK-23 ; reste l'endpoint)
- [ ] Si Spectra v2.20+ fixe le bug `wp_head`, marquer le workaround comme deprecated (mais le garder pour les sites non-upgradés) (constat du 31/10/2026 : en Spectra 2.20.5, le CSS de page sort sans le mu-plugin sur cours-ndrc.fr ; un seul site, à confirmer)

## Icônes Spectra

Fichier concerné : `references/spectra-icons-list.md`

- [ ] Endpoint `/skill-test/v1/inspect-icon/{name}` dans le mu-plugin compagnon
- [ ] Auto-validation des noms d'icônes dans `scripts/validate-block-markup.php` (P1 si nom hors whitelist) (`scripts/pre-flight-check.php` le fait déjà en P1, code QUIRK-8 ; reste `validate-block-markup.php`)
- [ ] Whitelist exhaustive auto-générée depuis le code source Spectra (parser `dist/blocks.min.js` pour extraire la liste FA)
- [ ] Tester sur Spectra v2.20+ pour voir si la liste évolue

## Block themes FSE

Fichier concerné : `references/block-theme-fse-rules.md`

- [ ] Router automatiquement vers les variables `--wp--preset--color-X` du thème si un block theme est détecté, au lieu d'hex directs

## Objectifs de couverture

- [ ] `references/design-baselines.md` : 100 % des valeurs typo/spacing utilisables sont dans le baseline
- [ ] `references/visual-pitfalls.md` : 90 % des « moves créatifs » qui foirent sont documentés

## Version 2.0

Fichier concerné : `workflows/deploy-template.md`

- [ ] Sauvegarder un template custom depuis une page existante, dans `templates/custom/`
