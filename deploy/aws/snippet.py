#!/usr/bin/env python3
import sys
h = open(sys.argv[1], encoding='utf-8').read()
start = int(sys.argv[2])
print(h[start:start+1200])
