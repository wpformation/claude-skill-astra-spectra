#!/usr/bin/env python3
"""Remplace dans un markup les blocs déclarés invalides par leur forme canonique
(sortie de `editor-check.py --canon`). Usage : apply-canon.py FICHIER.html|.md canon.json (pour un .md : premier bloc ```html)
Le bloc est retrouvé par son block_id ; ses blocs enfants sont inclus dans le remplacement."""
import json, os, re, sys
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _tpl import protect
path, canon = sys.argv[1], sys.argv[2]
full = open(path, encoding='utf-8').read()
md = path.endswith('.md')
if md:
    fm = re.search(r'```html\n(.*?)```', full, re.S)
    t = fm.group(1)
else:
    t = full
n = 0
t0 = t

def keys_of(text):
    res = {}
    text, _ = protect(text)
    for m in re.finditer(r'<!-- wp:([a-z0-9-]+/[a-z0-9-]+) (\{.*?\}) ?/?-->', text, re.S):
        try: at = json.loads(m.group(2))
        except Exception: continue
        res[(m.group(1), at.get('block_id'))] = set(at)
    return res
for it in json.load(open(canon, encoding='utf-8')):
    if not it['canon'] or it['canon'].startswith('ERREUR'): print('ignoré', it['id']); continue
    name = re.escape(it['name'].replace('core/', ''))
    name = re.escape(it['name'][5:] if it['name'].startswith('core/') else it['name'])
    if not it.get('id'): print('SANS block_id', name); continue
    m = re.search(r'<!-- wp:%s \{[^\n]*?"block_id":"%s"' % (name, re.escape(it['id'])), t)
    if not m: print('introuvable', it['id']); continue
    tok = re.compile(r'<!-- (/?)wp:%s(?=[\s/])(.*?)(/?)-->' % name, re.S)
    depth = 0; end = None
    for x in tok.finditer(t, m.start()):
        if x.group(1): depth -= 1
        elif x.group(3): pass
        else: depth += 1
        if depth == 0: end = x.end(); break
    old = t[m.start():end]
    if it['canon'].count('<!-- wp:') < old.count('<!-- wp:'):
        print('ignoré (perte de blocs enfants)', it['id']); continue
    t = t[:m.start()] + it['canon'].strip() + t[end:]; n += 1
before, after = keys_of(t0), keys_of(t)
for k, ks in before.items():
    lost = sorted(ks - after.get(k, set()) - {'className'})
    if lost: print('ATTRIBUTS PERDUS', k[0], k[1], lost)
if md: t = full[:fm.start(1)] + t + full[fm.end(1):]
open(path, 'w', encoding='utf-8', newline='').write(t)
print(n, 'blocs remplacés')
