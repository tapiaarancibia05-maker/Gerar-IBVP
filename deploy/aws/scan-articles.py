#!/usr/bin/env python3
import subprocess, re
slugs = [
    'el-liderazgo-de-ancianos-biblico',
    'como-evangelizar-a-los-hijos',
    'declaracion-ligonier-sobre-cristologia',
    'el-catolicismo-romano',
    'la-declaracion-sobre-la-justicia-social-y-el-evangelio',
    'membresia-en-la-iglesia',
    'el-bautismo',
]
for slug in slugs:
    html = subprocess.check_output(['curl', '-s', f'http://127.0.0.1/{slug}/'], text=True)
    ag = 'ibvp-article-grid' in html
    ah = 'Últimos Artículos' in html or 'ltimos Art' in html
    div = 'qQ5E1NTpcpDP' in html
    tmpl_b = 'vFQPv3a2EyWM' in html
    tmpl_a = 'tEYKuPs4IVeS' in html or 'j_LpQ0AVnj9V' in html
    print(f'{slug}: grid={ag} heading={ah} divider={div} tmplB={tmpl_b} tmplA={tmpl_a}')
