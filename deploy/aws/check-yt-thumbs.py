#!/usr/bin/env python3
import urllib.request, xml.etree.ElementTree as ET

CHANNEL = 'UCeqtzosFV3ewdkdukzTZ_vg'
feed = urllib.request.urlopen(f'https://www.youtube.com/feeds/videos.xml?channel_id={CHANNEL}', timeout=20).read()
root = ET.fromstring(feed)
ns = {
    'atom': 'http://www.w3.org/2005/Atom',
    'media': 'http://search.yahoo.com/mrss/',
    'yt': 'http://www.youtube.com/xml/schemas/2015',
}
for entry in root.findall('atom:entry', ns)[:15]:
    title = entry.find('atom:title', ns).text
    vid = entry.find('yt:videoId', ns)
    vid = vid.text if vid is not None else ''
    for q in ['maxresdefault', 'hqdefault', 'mqdefault', 'sddefault']:
        url = f'https://i.ytimg.com/vi/{vid}/{q}.jpg'
        try:
            req = urllib.request.Request(url, method='HEAD')
            r = urllib.request.urlopen(req, timeout=10)
            ok = r.status == 200
        except Exception:
            ok = False
        print(f"{q}: {'OK' if ok else 'FAIL'}", end='  ')
    print('\n ', title[:70], vid, '\n')
