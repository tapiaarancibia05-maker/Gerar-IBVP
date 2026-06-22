#!/usr/bin/env python3
import subprocess, sys
slug = sys.argv[1] if len(sys.argv) > 1 else 'el-bautismo'
html = subprocess.check_output(['curl', '-s', f'http://127.0.0.1/{slug}/'], text=True)
markers = ['ibvp-article-grid','zCi2gYCSMLQ7','qeZDA6vmcQAe','qQ5E1NTpcpDP','x6evv3FFa5dW','vFQPv3a2EyWM','tEYKuPs4IVeS','brz-root']
for m in markers:
    print(m, m in html)
