"""Variables de gabarit {{X}} dans un JSON de bloc : une valeur non guillemetée rend le JSON illisible.
protect() les remplace par un nombre sentinelle, restore() remet {{X}} après correction."""
import re

_BASE = 9990000

def protect(text):
    names = []
    def rep(m):
        names.append(m.group(2))
        return f'{m.group(1)}{_BASE + len(names)}{m.group(3)}'
    out = re.sub(r'([:\[,]\s*)\{\{([A-Z0-9_]+)\}\}(\s*[,}\]])', rep, text)
    return out, names

def restore(text, names):
    for i, n in enumerate(names, 1):
        text = text.replace(str(_BASE + i), '{{%s}}' % n)
    return text
