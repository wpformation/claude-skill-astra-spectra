# À faire : claude-skill-astra-spectra

Mis à jour le 23/12/2026 par Claude Code (pièges de cours-ndrc.fr, première fixture, feuille de route). Ce fichier est chargé à l'ouverture de chaque session : les points datés échus ou à 7 jours sont signalés dans la première réponse. Un point par ligne ; le détail reste dans l'issue, la pull request ou le document lié.

## Attend Fabrice


## Travail des agents

- [ ] Liste « TODO avant v1.0 », 5 cases encore ouvertes : 27 captures des 9 patterns sur 3 palettes, 9 captures des 3 templates, régression visuelle en GitHub Actions, fixtures `_palettes/*.json` (1 faite sur 4) et `tested-on-palettes` (3 patterns sur 35, 1 palette). Les 2 dernières attendent des captures sous Astra, sur un site neuf et un ancien, car l'ordre des couleurs a changé en Astra 4.8.9 ; la capture « astra-default » est en fait sous Twenty Twenty-Five. Pas d'étiquette v1.0 avant qu'elles soient toutes cochées (version actuelle : 1.0-rc6 du 02/05/2026). Lien : `screenshots/README.md`.
- [ ] Outils en retard sur les références (relevé du 23/12/2026) : `scripts/post-page-via-rest.php` n'envoie aucune méta Astra ; `SKILL.md` annonce les routes `configure-page` et `purge-caches`, absentes de `scripts/` ; `scripts/pre-flight-check.php` (QUIRK-17) contrôle `paddingBtnLeft`, que Spectra ne lit pas sur les boutons ; 3 patterns (`hero-cta-split`, `pricing-3-tiers`, `cta-banner-fullwidth`) emploient `backgroundColor` sur `uagb/buttons-child`, dont l'attribut est `background`, à vérifier en rendu réel avant correction. Lien : quirks #13 et #17 de `references/spectra-attributes-quirks.md`.

## Sans échéance

- [ ] Contenus prévus pour la v1.0 finale : PDF du lead magnet (25 captures, gabarit LaTeX à créer), page et route API sur wpformation.com, 6 patterns et 5 templates supplémentaires, liste des icônes. Lien : `CHANGELOG.md`, section « [Unreleased] » ; `lead-magnet/README.md`.
- [ ] Évaluations sans intégration continue (proposition seulement). Lien : `evals/README.md`, section « En CI (proposition) ».
- [ ] Pistes v1.1 et suivantes, aucune engagée. Lien : `ROADMAP.md`.
