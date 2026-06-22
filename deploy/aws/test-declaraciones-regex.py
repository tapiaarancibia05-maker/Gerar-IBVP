#!/usr/bin/env python3
import re
import urllib.request

h = urllib.request.urlopen(
    "http://127.0.0.1/la-declaracion-sobre-la-justicia-social-y-el-evangelio/",
    timeout=30,
).read().decode("utf-8", "replace")

avatar = "kZfj0IzVLIEe"
author = "bV2MvPtHmJ16"
pattern = (
    r'<div id="" class="brz-css-d-wrapper[^"]*brz-wrapper">\s*<div class="brz-image[^"]*" data-brz-custom-id="'
    + re.escape(avatar)
    + r'"[\s\S]*?</div>\s*</div>\s*<div id="" class="brz-css-d-wrapper[^"]*brz-wrapper">\s*<div class="brz-rich-text[^"]*" data-brz-custom-id="'
    + re.escape(author)
    + r'"[\s\S]*?</div>\s*</div>\s*</div>'
)
print("matches", len(re.findall(pattern, h)))

featured = "nC2t9RK4lWJQ"
fp = (
    r'(<div class="brz-image[^"]*" data-brz-custom-id="'
    + re.escape(featured)
    + r'">[\s\S]*?</div>\s*</div>)'
)
print("featured blocks", len(re.findall(fp, h)))
print("no-image", h.count("no-image.png"))
