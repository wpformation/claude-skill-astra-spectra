#!/usr/bin/env python3
"""Contrôle en rendu réel : charge un markup de blocs dans l'éditeur WordPress,
compte les blocs que l'éditeur déclare invalides, puis capture le frontend.

Usage (WordPress local avec Astra + Spectra, connexion automatique) :
  uv run --with playwright python scripts/editor-check.py FICHIER [--base http://127.0.0.1:9400]
      [--shot dossier] [--name nom] [--css fichier.css]

FICHIER : .html (markup brut) ou .md de pattern (premier bloc ```html). Les {{VARIABLES}}
sont remplacées par des valeurs d'exemple. Sortie JSON : blocs, invalides, motifs.
"""
import argparse, json, re, sys, os
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _tpl import protect, restore
sys.stdout.reconfigure(encoding='utf-8')
from pathlib import Path
from playwright.sync_api import sync_playwright

NUM_SAMPLES = {'OVERLAY_OPACITY': '0.7'}
SAMPLES = {
    'HEADLINE': 'Un titre principal pour la page', 'SUBLINE': 'Une description courte qui présente l\u2019offre en une phrase.',
    'IMAGE': 'IMG', 'LINK': '#', 'LABEL': 'Libellé',
}
IMG = "http://127.0.0.1:9401/ph.svg"  # gabarit gris servi en local : python -m http.server 9401 dans un dossier contenant ph.svg

def extract(path, keep=False):
    t = Path(path).read_text(encoding='utf-8')
    if path.endswith('.md'):
        m = re.search(r'```html\n(.*?)```', t, re.S)
        t = m.group(1)
    if keep: return protect(t)
    t, nums = protect(t)
    from _tpl import _BASE
    for i, n in enumerate(nums, 1):  # variable numérique non guillemetée : valeur d'exemple réaliste plutôt que la sentinelle
        if n in NUM_SAMPLES: t = t.replace(str(_BASE + i), NUM_SAMPLES[n])
    t = re.sub(r'https?://[^"\s\\)]*\.local/[^"\s\\)]*\.(?:jpg|jpeg|png|webp)', IMG, t)  # images d'un site de dev absent : gabarit gris
    def rep(m):
        k = m.group(1)
        if 'URL' in k and ('IMAGE' in k or 'IMG' in k or 'PHOTO' in k or 'BG' in k or 'AVATAR' in k): return IMG
        if 'URL' in k or 'LINK' in k: return '#'
        if 'ICON' in k: return 'circle-check'
        if 'ALT' in k: return 'Illustration'
        if k in SAMPLES: return SAMPLES[k]
        return 'Texte ' + k.lower().replace('_', ' ')
    t = t.replace('{slug}', 'demo')
    return re.sub(r'\{\{([A-Z0-9_]+)\}\}', rep, t)

JS = r"""
async ([markup, CANON]) => {
  for (let i = 0; i < 100 && !wp.blocks.getBlockTypes().some(t => t.name.startsWith('uagb/')); i++) await new Promise(r => setTimeout(r, 200));
  const blocks = wp.blocks.parse(markup);
  const out = {total:0, invalid:[], names:{}};
  const walk = (bs, depth) => bs.forEach(b => {
    out.total++; out.names[b.name] = (out.names[b.name]||0)+1;
    if (!b.isValid) {
      const iss = b.validationIssues || [];
      const full = iss.find(i => (i.args||[]).length >= 5) || iss.find(i => (i.args||[]).length >= 4);
      let diff = null;
      if (full) { const g = String(full.args[full.args.length-2]), o = String(full.args[full.args.length-1]); let k = 0; while (k < g.length && g[k] === o[k]) k++;
        diff = {attendu: g.slice(Math.max(0,k-60), k+140), trouve: o.slice(Math.max(0,k-60), k+140)}; }
      let canon = null;
      if (CANON) { try { const re = (x) => wp.blocks.createBlock(x.name, x.attributes, (x.innerBlocks||[]).map(re)); canon = wp.blocks.serialize([re(b)]); } catch (e) { canon = 'ERREUR ' + e.message; } }
      out.invalid.push({name:b.name, id:(b.attributes||{}).block_id||null, diff, canon,
        raisons: iss.map(i => String((i.args||[])[0]).replace(/%[so]/g,'~').slice(0,90) + ' ' + (i.args||[]).slice(1,3).filter(a=>typeof a==='string').join(' / ').slice(0,100)).filter(r=>!r.startsWith('Block validation failed')).slice(0,3)});
    }
    walk(b.innerBlocks||[], depth+1);
  });
  walk(blocks, 0);
  out.schemas = {};
  Object.keys(out.names).forEach(n => { const t = wp.blocks.getBlockType(n); if (t) out.schemas[n] = Object.keys(t.attributes); });
  return out;
}
"""

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('file'); ap.add_argument('--base', default='http://127.0.0.1:9400')
    ap.add_argument('--shot'); ap.add_argument('--name'); ap.add_argument('--css'); ap.add_argument('--keep', action='store_true', help='garder les {{VARIABLES}} telles quelles (pour --canon)'); ap.add_argument('--canon', help='fichier JSON où écrire le markup canonique de chaque bloc invalide')
    a = ap.parse_args()
    markup, names = (lambda r: r if isinstance(r, tuple) else (r, []))(extract(a.file, a.keep))
    name = a.name or Path(a.file).stem
    with sync_playwright() as p:
        import os; b = p.chromium.launch(executable_path=os.environ.get('CHROMIUM_PATH') or None)
        pg = b.new_page(viewport={'width': 1440, 'height': 900})
        pg.goto(a.base + '/wp-admin/post-new.php?post_type=page', wait_until='load')
        pg.wait_for_function("window.wp && wp.blocks && wp.data && wp.data.select('core/block-editor')", timeout=90000)
        try:
            pg.evaluate("wp.data.dispatch('core/preferences').set('core/edit-post','welcomeGuide',false)")
        except Exception: pass
        res = pg.evaluate(JS, [markup, bool(a.canon)])
        if a.canon: Path(a.canon).write_text(json.dumps([{'id': x['id'], 'name': x['name'], 'canon': restore(x['canon'] or '', names)} for x in res['invalid']], ensure_ascii=False, indent=1), encoding='utf-8')
        for x in res['invalid']: x.pop('canon', None)
        ignores = {}
        for m in re.finditer(r'<!-- wp:([a-z0-9-]+/[a-z0-9-]+) (\{.*?\}) /?-->', markup, re.S):
            sch = res['schemas'].get(m.group(1))
            if sch is None: continue
            try: at = json.loads(m.group(2))
            except Exception: ignores[m.group(1) + ' ?'] = ['JSON illisible']; continue
            bad = [k for k in at if k not in sch and k not in ('className',)]
            if bad: ignores[m.group(1) + ' ' + str(at.get('block_id', ''))] = bad
        print(json.dumps({'file': a.file, 'blocs': res['total'], 'invalides': len(res['invalid']), 'details': res['invalid'], 'attributs_ignores': ignores, 'types': res['names']}, ensure_ascii=False, indent=1))
        if a.shot:
            Path(a.shot).mkdir(parents=True, exist_ok=True)
            # publier la page via l'éditeur pour la voir côté visiteur
            r = pg.evaluate("""async ([markup, css]) => {
              const blocks = wp.blocks.parse(markup);
              wp.data.dispatch('core/block-editor').resetBlocks(blocks);
              wp.data.dispatch('core/editor').editPost({title:'Test', content: wp.blocks.serialize(blocks), status:'publish'});
              if (css) wp.data.dispatch('core/editor').editPost({meta:{_uag_custom_page_level_css: css}});
              await wp.data.dispatch('core/editor').savePost();
              return wp.data.select('core/editor').getPermalink();
            }""", [markup, Path(a.css).read_text(encoding='utf-8') if a.css else ''])
            pg.wait_for_timeout(1500)
            for w, h, tag in ((1440, 900, 'desktop'), (390, 844, 'mobile')):
                pg.set_viewport_size({'width': w, 'height': h})
                pg.goto(r, wait_until='networkidle'); pg.wait_for_timeout(1000)
                el = pg.query_selector('.entry-content')
                (el or pg).screenshot(path=f'{a.shot}/{name}-{tag}.png') if el else pg.screenshot(path=f'{a.shot}/{name}-{tag}.png', full_page=True)
            print('frontend:', r)
        b.close()
main()
