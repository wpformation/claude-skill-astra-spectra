"""Clique chaque onglet d'une page publiée (rendu visiteur) et capture : python click-tabs.py URL dossier"""
import os, sys
from playwright.sync_api import sync_playwright
url, out = sys.argv[1], sys.argv[2]
with sync_playwright() as p:
    b = p.chromium.launch(executable_path=os.environ.get('CHROMIUM_PATH') or None)
    pg = b.new_page(viewport={'width': 1200, 'height': 700}); pg.goto(url, wait_until='networkidle')
    tabs = pg.locator('.uagb-tabs__panel .uagb-tab a')
    for i in range(tabs.count()):
        tabs.nth(i).click(); pg.wait_for_timeout(400)
        vis = pg.evaluate("[...document.querySelectorAll('.uagb-tabs__body-container')].map(e => getComputedStyle(e).display !== 'none' && e.offsetHeight > 0 ? e.innerText.trim() : null)")
        print(i, tabs.nth(i).inner_text().strip(), '| panneaux visibles :', [v for v in vis if v])
        pg.locator('.entry-content').screenshot(path=f'{out}/tab-{i+1}.png')
    b.close()
