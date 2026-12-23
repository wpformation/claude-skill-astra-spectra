# PLAN | claude-skill-astra-spectra

Skill Claude Code publié (MIT) qui transforme un brief en page WordPress Spectra et Astra, version 1.0-rc6.

## Commencer
- Travail restant → A-FAIRE.md
- Point d'entrée du skill (guardrails, règles) → SKILL.md ; présentation publique → README.md
- Pistes v1.1 et suivantes → ROADMAP.md
- Historique des versions → CHANGELOG.md ; installation → INSTALL.md
- Pas de journal du jour ni de dossier de décisions : les décisions vivent dans CHANGELOG.md et les pull requests

## Travailler
- Connaissance (pièges, baselines, règles) → references/
- Patterns et templates de pages → patterns/, templates/ ; recettes Spectra et Astra → modules/
- Procédures pas à pas → workflows/ ; scripts PHP utilitaires → scripts/
- Tests : évaluations → evals/ (run-evals.php, et check-tools.php sans WordPress) ; exemples complets → examples/

## Ranger
- Captures et preuves visuelles → screenshots/<site-palette>/ (règles dans screenshots/README.md) ; palettes de test → screenshots/_palettes/
- Lead magnet (PDF à venir) → lead-magnet/
- Nouvelle règle ou piège → references/, puis mention dans CHANGELOG.md

## Attention
- Copies de travail → .claude/worktrees/<sujet>/ ; le dossier partagé reste sur master et propre
- Dépôt public : aucun identifiant, aucune donnée de client dans un fichier versionné
