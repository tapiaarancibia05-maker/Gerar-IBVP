#!/usr/bin/env python3
import re
import urllib.request

html = urllib.request.urlopen("http://127.0.0.1/sermones/", timeout=20).read().decode("utf-8", "replace")
pos = html.find('data-brz-custom-id="grhueodisjxznfccnumbqogoddsaaqmxeeyj"')
print(html[pos:pos+1500])
