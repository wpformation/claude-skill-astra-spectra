#!/usr/bin/env python3
"""Renomme dans un markup (.html ou premier ```html d'un .md) les attributs inventés en
attributs réels de Spectra 2.20 (schéma relevé dans l'éditeur). Usage : fix-attrs.py FICHIER
Affiche les renommages ; `editor-check.py --keep` liste ce qui reste ignoré."""
import json, os, re, sys
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from _tpl import protect, restore

def corners(prefix_from, prefix_to, suffix_from='', suffix_to=''):
    m = {}
    for c in ('TopLeft', 'TopRight', 'BottomLeft', 'BottomRight'):
        m[f'{prefix_from}{c}{suffix_from}'] = f'{prefix_to}{c}{suffix_to}'
    return m

def sides(prefix_from, prefix_to):
    return {f'{prefix_from}{s}Width': f'{prefix_to}{s}Width' for s in ('Top', 'Right', 'Bottom', 'Left')}

RN = {}
adv = {'headingFontWeight': 'headFontWeight'}
for d, s in (('Desktop', ''), ('Tablet', 'Tablet'), ('Mobile', 'Mobile')):
    adv[f'headingFontSize{d}'] = f'headFontSize{s}'
    adv[f'headingLineHeight{d}'] = f'headLineHeight{s}'
    adv[f'subHeadingFontSize{d}'] = f'subHeadFontSize{s}'
    adv[f'subHeadingTopMargin{d}'] = f'headSpace{s}'
RN['uagb/advanced-heading'] = adv

cont = {'widthTypeDesktop': 'widthType', 'borderStyle': 'containerBorderStyle', 'borderColor': 'containerBorderColor'}
cont.update(corners('borderRadius', 'containerBorder', '', 'Radius'))
cont.update(sides('border', 'containerBorder'))
RN['uagb/container'] = cont

img = corners('borderRadius', 'imageBorder', '', 'Radius')
img.update({'boxShadowColor': 'imageBoxShadowColor', 'boxShadowVOffset': 'imageBoxShadowVOffset', 'boxShadowHOffset': 'imageBoxShadowHOffset',
            'boxShadowBlur': 'imageBoxShadowBlur', 'boxShadowSpread': 'imageBoxShadowSpread'})
RN['uagb/image'] = img
ib = {'headingTitle': 'infoBoxTitle', 'headingFontWeight': 'headFontWeight', 'subHeadingFontWeight': 'subHeadFontWeight',
      'subHeadingLetterSpacing': 'subHeadLetterSpacing', 'iconBgColor': 'iconBackgroundColor', 'separatorWidth': 'seperatorWidth',
      'descColor': 'subHeadingColor', 'iconBgHoverColor': 'iconBackgroundHoverColor'}
for d, sfx in (('Desktop', ''), ('Tablet', 'Tablet'), ('Mobile', 'Mobile')):
    ib[f'headingFontSize{d}'] = f'headFontSize{sfx}'; ib[f'headingLineHeight{d}'] = f'headLineHeight{sfx}'
    ib[f'subHeadingFontSize{d}'] = f'subHeadFontSize{sfx}'; ib[f'subHeadingLineHeight{d}'] = f'subHeadLineHeight{sfx}'
    ib[f'descFontSize{d}'] = f'subHeadFontSize{sfx}'; ib[f'descLineHeight{d}'] = f'subHeadLineHeight{sfx}'
    ib[f'iconSize{d}'] = f'iconSize{sfx}'
RN['uagb/info-box'] = ib
RN['uagb/icon-list'] = {'label_color': 'labelColor', 'icon_color': 'iconColor'}
# Correspondances établies par comparaison avec le schéma réel de Spectra 2.20 (scripts/spectra-attr-map.json)
import os
_m = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'spectra-attr-map.json')
if os.path.exists(_m):
    for _b, _t in json.load(open(_m, encoding='utf-8')).items():
        for _k, _v in _t.items(): RN.setdefault(_b, {}).setdefault(_k, _v)

# Blocs dont le CSS vise un identifiant d'ancien format (#uagb-adv-heading-...) tant que classMigrate n'est pas vrai
# (includes/blocks/*/frontend.css.php, Spectra 2.20) : sans lui, taille, couleur et alignement ne s'appliquent pas.
NEEDS_TRUE = {
    'uagb/advanced-heading': ['classMigrate'], 'uagb/info-box': ['classMigrate'], 'uagb/icon-list': ['classMigrate', 'childMigrate'],
    'uagb/marketing-button': ['classMigrate'], 'uagb/social-share': ['classMigrate'], 'uagb/table-of-contents': ['classMigrate'],
    'uagb/team': ['classMigrate'], 'uagb/testimonial': ['classMigrate'], 'uagb/call-to-action': ['classMigrate'],
    'uagb/blockquote': ['classMigrate'], 'uagb/content-timeline': ['classMigrate'], 'uagb/restaurant-menu': ['classMigrate'],
    'uagb/buttons': ['classMigrate', 'childMigrate'],
}

CARD_KEYS = re.compile(r'^(backgroundColor|containerPadding(Top|Bottom|Left|Right)(Desktop|Tablet|Mobile)|borderRadius(TopLeft|TopRight|BottomLeft|BottomRight)|boxShadow\w+|width(Desktop|Tablet|Mobile)|widthType(Desktop|Tablet|Mobile)|border(Style|Color|(Top|Right|Bottom|Left)Width))$')

def wrap_cards(text, report):
    """uagb/info-box n'a ni fond, ni ombre, ni largeur : ces réglages passent sur un conteneur qui l'enveloppe."""
    out, pos = [], 0
    for m in re.finditer(r'<!-- wp:uagb/info-box (\{.*?\}) -->', text, re.S):
        try: at = json.loads(m.group(1))
        except Exception: continue
        card = {k: v for k, v in at.items() if CARD_KEYS.match(k)}
        if not card: continue
        end = text.index('<!-- /wp:uagb/info-box -->', m.end()) + len('<!-- /wp:uagb/info-box -->')
        rest = {k: v for k, v in at.items() if k not in card}
        cid = str(at.get('block_id', 'x')) + '-card'
        c = {'block_id': cid, 'variationSelected': True, 'contentWidth': 'boxed', 'directionDesktop': 'column', 'alignItemsDesktop': 'flex-start'}
        for k, v in card.items():
            nk = k
            if k.startswith('containerPadding'):
                mm = re.match(r'containerPadding(Top|Bottom|Left|Right)(Desktop|Tablet|Mobile)', k); nk = f'{mm.group(1).lower()}Padding{mm.group(2)}'
            elif k.startswith('widthType'): nk = 'widthType' if k.endswith('Desktop') else k
            elif k == 'widthDesktop': nk = 'widthDesktop'
            elif k.startswith('borderRadius'): nk = 'containerBorder' + k[len('borderRadius'):] + 'Radius'
            elif k in ('borderStyle', 'borderColor'): nk = 'containerB' + k[1:]
            elif re.match(r'border(Top|Right|Bottom|Left)Width$', k): nk = 'containerB' + k[1:]
            c[nk] = v
        if 'backgroundColor' in c: c['backgroundType'] = 'color'
        j = lambda d: json.dumps(d, ensure_ascii=False, separators=(',', ':'))
        out.append(text[pos:m.start()])
        out.append('<!-- wp:uagb/container %s -->\n<div class="wp-block-uagb-container uagb-block-%s">' % (j(c), cid))
        out.append('<!-- wp:uagb/info-box %s -->' % j(rest) + text[m.end():end])
        out.append('</div>\n<!-- /wp:uagb/container -->')
        pos = end
        report.append(f'uagb/info-box {at.get("block_id")}: fond, ombre, largeur -> conteneur {cid}')
    out.append(text[pos:])
    return ''.join(out)

def fix(text, report):
    text, names = protect(text)
    text = wrap_cards(text, report)
    return restore(_fix(text, report), names)

def _fix(text, report):
    def sub(m):
        name, raw, end = m.group(1), m.group(2), m.group(3)
        table = RN.get(name, {})
        if not table and name not in NEEDS_TRUE: return m.group(0)
        try: at = json.loads(raw)
        except Exception: report.append(f'JSON illisible : {name}'); return m.group(0)
        out = {}
        for k, v in at.items():
            nk = table.get(k, k)
            if nk != k:
                report.append(f'{name} {at.get("block_id")}: {k} -> {nk}')
                if nk in at: continue
            out[nk] = v
        if name == 'uagb/advanced-heading' and 'headingDesc' in out and 'headingDescToggle' not in out:
            out['headingDescToggle'] = True; report.append(f'{name} {at.get("block_id")}: + headingDescToggle')
        for k in NEEDS_TRUE.get(name, []):
            if not out.get(k): out[k] = True; report.append(f'{name} {at.get("block_id")}: + {k}')
        if name == 'uagb/container' and out.get('backgroundType') == 'gradient':
            # Spectra lit gradientValue (chaîne CSS complète) ; backgroundGradient* et gradientColor* ne servent pas au rendu.
            g = {k: out.pop(k) for k in list(out) if k.startswith(('backgroundGradient', 'gradientColor', 'gradientLocation', 'gradientAngle', 'gradientType'))}
            if g and 'gradientValue' not in out:
                gt = g.get('backgroundGradientType', g.get('gradientType', 'linear'))
                c1 = g.get('backgroundGradientColor1', g.get('gradientColor1', '#06558a')); c2 = g.get('backgroundGradientColor2', g.get('gradientColor2', '#0063A1'))
                l1 = g.get('backgroundGradientLocation1', g.get('gradientLocation1', 0)); l2 = g.get('backgroundGradientLocation2', g.get('gradientLocation2', 100))
                ang = g.get('backgroundGradientAngle', g.get('gradientAngle', 135))
                head = f'{ang}deg' if gt == 'linear' else 'circle'
                out['gradientValue'] = f'{gt}-gradient({head}, {c1} {l1}%, {c2} {l2}%)'
                report.append(f'{name} {at.get("block_id")}: dégradé -> gradientValue')
        return '<!-- wp:%s %s%s-->' % (name, json.dumps(out, ensure_ascii=False, separators=(',', ':')), end)
    return re.sub(r'<!-- wp:([a-z0-9-]+/[a-z0-9-]+) (\{.*?\})( /?)-->', sub, text, flags=re.S)

if __name__ == '__main__':
    path = sys.argv[1]
    full = open(path, encoding='utf-8').read()
    report = []
    if path.endswith('.md'):
        fm = re.search(r'```html\n(.*?)```', full, re.S)
        new = full[:fm.start(1)] + fix(fm.group(1), report) + full[fm.end(1):]
    else:
        new = fix(full, report)
    open(path, 'w', encoding='utf-8', newline='').write(new)
    print('\n'.join(report) or 'rien à renommer')
