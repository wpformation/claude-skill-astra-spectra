"""Produit le markup canonique d'un arbre de blocs, par l'éditeur réel (createBlock + serialize).
Usage : python gen-block.py arbre.json > sortie.html ; arbre = {"name","attrs","inner":[...]} (innerHTML via "html" pour les blocs core)."""
import json, os, sys
from playwright.sync_api import sync_playwright
tree = json.load(open(sys.argv[1], encoding='utf-8'))
JS = """(tree) => {
  const mk = t => wp.blocks.createBlock(t.name, t.attrs || {}, (t.inner || []).map(mk));
  return wp.blocks.serialize(mk(tree));
}"""
with sync_playwright() as p:
    b = p.chromium.launch(executable_path=os.environ.get('CHROMIUM_PATH') or None)
    pg = b.new_page()
    pg.goto('http://127.0.0.1:9400/wp-admin/post-new.php?post_type=page', wait_until='load')
    pg.wait_for_function("window.wp && wp.blocks && wp.blocks.getBlockTypes().some(t => t.name === 'uagb/tabs')", timeout=90000)
    sys.stdout.reconfigure(encoding='utf-8'); print(pg.evaluate(JS, tree)); b.close()
