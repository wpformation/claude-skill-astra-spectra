#!/bin/sh
# Enchaîne : renommage des attributs, forme canonique des blocs invalides, contrôle.
# Garde-fou : si une seule {{VARIABLE}} disparaît, le fichier d'origine est rétabli et le code de sortie est 1.
# Usage : scripts/fix-pattern.sh patterns/xxx.md   (CHROMIUM_PATH facultatif)
f="$1"; d="$(dirname "$0")"; t="${TMPDIR:-/tmp}"; tmp="$t/canon-$$.json"; bak="$t/orig-$$.bak"
cp "$f" "$bak"
vars() { grep -o '{{[A-Za-z0-9_]*}}' "$1" | sort -u; }
python "$d/fix-attrs.py" "$f" >/dev/null
uv run --with playwright python "$d/editor-check.py" "$f" --keep --canon "$tmp" >/dev/null
python "$d/apply-canon.py" "$f" "$tmp"
lost=$(comm -23 "$(vars "$bak" > "$t/v1-$$"; echo "$t/v1-$$")" "$(vars "$f" > "$t/v2-$$"; echo "$t/v2-$$")")
if [ -n "$lost" ]; then
  cp "$bak" "$f"; echo "ERREUR : variables perdues, fichier d'origine rétabli :"; echo "$lost"; rm -f "$bak" "$tmp" "$t/v1-$$" "$t/v2-$$"; exit 1
fi
rm -f "$bak" "$tmp" "$t/v1-$$" "$t/v2-$$"
uv run --with playwright python "$d/editor-check.py" "$f" --keep | python -c "import json,sys;r=json.load(sys.stdin);print('blocs',r['blocs'],'invalides',r['invalides'],'ignorés',r['attributs_ignores']);sys.exit(1 if r['invalides'] or r['attributs_ignores'] else 0)"
