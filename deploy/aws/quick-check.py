#!/usr/bin/env python3
import re
import urllib.request
html = urllib.request.urlopen("http://127.0.0.1/sermones/", timeout=20).read().decode("utf-8", "replace")
print("brz-posts count", html.count("brz-posts"))
for pid in ["grhueodisjxznfccnumbqogoddsaaqmxeeyj", "rsosebrhjxfhtacqexbtyfvdteeltahyzofp"]:
    print(pid, pid in html)
print("items", html.count('brz-posts__item'))
print("ibvp-archive", "ibvp-archive" in html)
