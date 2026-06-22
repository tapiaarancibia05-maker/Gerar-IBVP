#!/usr/bin/env python3
import urllib.request

h = urllib.request.urlopen("http://127.0.0.1/quienes-somos/", timeout=20).read().decode("utf-8", "replace")
print("sed_ut=", "Sed ut perspiciatis" in h)
print("quienes=", "Quienes Somos" in h)
print("sections=", h.count("brz-section"))
print("epEJtTJJ84qO=", "epEJtTJJ84qO" in h)
