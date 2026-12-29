# À faire : claude-skill-astra-spectra

Mis à jour le 29/12/2026 par Claude Code (contrôle en éditeur des patterns). Ce fichier est chargé à l'ouverture de chaque session : les points datés échus ou à 7 jours sont signalés dans la première réponse. Un point par ligne ; le détail reste dans l'issue, la pull request ou le document lié.

## Attend Fabrice


## Travail des agents

- [ ] Liste « TODO avant v1.0 », 5 cases encore ouvertes : 27 captures des 9 patterns sur 3 palettes, 9 captures des 3 templates, régression visuelle en GitHub Actions, fixtures `_palettes/*.json` (1 faite sur 4) et `tested-on-palettes` (3 patterns sur 35, 1 palette). Les 2 dernières attendent des captures sous Astra, sur un site neuf et un ancien, car l'ordre des couleurs a changé en Astra 4.8.9 ; la capture « astra-default » est en fait sous Twenty Twenty-Five. Pas d'étiquette v1.0 avant qu'elles soient toutes cochées (version actuelle : 1.0-rc6 du 02/05/2026). Lien : `screenshots/README.md`.
- [ ] Contrôle en éditeur des autres patterns (`scripts/fix-pattern.sh`, capture à regarder après chaque passage). Faits le 29/12/2026 : 9 patterns à 0 bloc invalide et landing-formation-complete (PR `claude/nuit-2912`). Restent : about-story-split (1 invalide), countdown-launch (4), features-numbered (6), forms (5), slider-carousel (5), stats-bar-editorial (5), stats-counters (4), testimonials-cards (8), social-share (6), icon-list (3), image-gallery, modal, popup-builder, how-to-steps, review-product, marketing-buttons, table-of-contents, inline-notice, lottie, star-rating, templates. Piège : la forme canonique d'un bloc exotique remplace le contenu par des valeurs par défaut ; relire chaque diff. Lien : `references/spectra-attributes-quirks.md`, quirk 26.

## Sans échéance

- [ ] Contenus prévus pour la v1.0 finale : PDF du lead magnet (25 captures, gabarit LaTeX à créer), page et route API sur wpformation.com, 6 patterns et 5 templates supplémentaires, liste des icônes. Lien : `CHANGELOG.md`, section « [Unreleased] » ; `lead-magnet/README.md`.
- [ ] Évaluations sans intégration continue (proposition seulement). Lien : `evals/README.md`, section « En CI (proposition) ».
- [ ] Pistes v1.1 et suivantes, aucune engagée. Lien : `ROADMAP.md`.
