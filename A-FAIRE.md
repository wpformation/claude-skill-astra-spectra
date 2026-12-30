# À faire : claude-skill-astra-spectra

Mis à jour le 29/12/2026 par Claude Code (contrôle en éditeur des patterns). Ce fichier est chargé à l'ouverture de chaque session : les points datés échus ou à 7 jours sont signalés dans la première réponse. Un point par ligne ; le détail reste dans l'issue, la pull request ou le document lié.

## Attend Fabrice


## Travail des agents

- [ ] Liste « TODO avant v1.0 », 5 cases encore ouvertes : 27 captures des 9 patterns sur 3 palettes, 9 captures des 3 templates, régression visuelle en GitHub Actions, fixtures `_palettes/*.json` (1 faite sur 4) et `tested-on-palettes` (3 patterns sur 35, 1 palette). Les 2 dernières attendent des captures sous Astra, sur un site neuf et un ancien, car l'ordre des couleurs a changé en Astra 4.8.9 ; la capture « astra-default » est en fait sous Twenty Twenty-Five. Pas d'étiquette v1.0 avant qu'elles soient toutes cochées (version actuelle : 1.0-rc6 du 02/05/2026). Lien : `screenshots/README.md`.
- [ ] Patterns encore à l'origine après la passe du 29/12/2026 (`scripts/fix-pattern.sh` les dégrade : perte de contenu ou d'attributs réels ; à refaire à la main avec `scripts/gen-block.py`, comme tabs-section) : about-story-split, countdown-launch, features-numbered, forms, stats-counters, stats-bar-editorial, testimonials-cards, how-to-steps, icon-list, slider-carousel, social-share, image-gallery, modal, popup-builder, review-product, marketing-buttons, table-of-contents, inline-notice, lottie, star-rating, google-maps, article-content-rich, templates. Trois patterns visent des blocs absents de Spectra 2.20.11 (`uagb/post`, `uagb/post-masonry`, `uagb/timeline`, `uagb/price-list`) : post-display, timeline-vertical et price-list sont « verts » à tort (blocs `core/missing`) ; équivalents réels : `uagb/post-grid`, `uagb/content-timeline`. Lien : `references/spectra-attributes-quirks.md`, quirk 26.

## Sans échéance

- [ ] Contenus prévus pour la v1.0 finale : PDF du lead magnet (25 captures, gabarit LaTeX à créer), page et route API sur wpformation.com, 6 patterns et 5 templates supplémentaires, liste des icônes. Lien : `CHANGELOG.md`, section « [Unreleased] » ; `lead-magnet/README.md`.
- [ ] Évaluations sans intégration continue (proposition seulement). Lien : `evals/README.md`, section « En CI (proposition) ».
- [ ] Pistes v1.1 et suivantes, aucune engagée. Lien : `ROADMAP.md`.
