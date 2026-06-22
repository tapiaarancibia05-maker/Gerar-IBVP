#!/usr/bin/env python3
import sys
html = open(sys.argv[1], encoding='utf-8', errors='replace').read()
for cid in ['d3d1BbGPBbzB', 'tEYKuPs4IVeS']:
    heading = html.find(f'data-brz-custom-id="{cid}"')
    grid = html.find('ibvp-sermon-grid')
    print(f'{cid} heading={heading} grid={grid}')
    if heading >= 0 and grid >= 0:
        print('  grid after heading:', grid > heading)
        print('  u8SD after heading has grid:', 'ibvp-sermon-grid' in html[heading:heading+25000])
