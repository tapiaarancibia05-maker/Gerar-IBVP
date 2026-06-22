#!/usr/bin/env python3
import sys
h = open(sys.argv[1], encoding='utf-8').read()
for cid in ['qiGd2818grjE', 'vMJzoOs07BuC', 'zCi2gYCSMLQ7', 'qANUWq_9obBX']:
    i = h.find(cid)
    if i >= 0:
        print('===', cid, '===')
        print(h[max(0,i-300):i+500].replace('\n', ' ')[:700])
        print()
