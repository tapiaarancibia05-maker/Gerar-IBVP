#!/usr/bin/env python3
import sys
html = open(sys.argv[1], encoding='utf-8').read()
for n in ['ibvp-article-grid', 'ibvpLatestArticles', 'aF4d9v1ftvXm', 'vNWRNBlxTQUj', 'qOI4_j9YBP31', 'brz-posts__items']:
    print(n, html.find(n))
