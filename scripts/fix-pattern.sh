#!/bin/sh
# Enchaîne : renommage des attributs, puis forme canonique des blocs encore invalides, puis contrôle.
# Usage : scripts/fix-pattern.sh patterns/xxx.md   (variables d'environnement : CHROMIUM_PATH facultatif)
f="$1"; d="$(dirname "$0")"; tmp="${TMPDIR:-/tmp}/canon-$$.json"
python "$d/fix-attrs.py" "$f" >/dev/null
uv run --with playwright python "$d/editor-check.py" "$f" --keep --canon "$tmp" >/dev/null
python "$d/apply-canon.py" "$f" "$tmp"
uv run --with playwright python "$d/editor-check.py" "$f" --keep | python -c "import json,sys;r=json.load(sys.stdin);print('blocs',r['blocs'],'invalides',r['invalides'],'ignorés',r['attributs_ignores'])"
