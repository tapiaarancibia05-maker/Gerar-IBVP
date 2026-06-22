#!/usr/bin/env python3
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/quienes-somos/", timeout=20).read().decode("utf-8", "replace")
checks = [
    ("Rodrigo Ávila", "Rodrigo Ávila" in h),
    ("Nací Valparaíso", "Nací y crecí" in h),
    ("Minnesota", "Minnesota" in h),
    ("Master's Seminary", "Master" in h),
    ("Vivimos Chile", "Vivimos en Chile durante un año" in h),
]
for name, ok in checks:
    print(f"{name}={ok}")
