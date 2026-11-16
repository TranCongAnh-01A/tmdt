"""Xuất giao diện GGStudio (WordPress) thành bộ HTML/CSS/JS tĩnh.

Cách chạy: python export_static.py <thư mục đích>
- Mỗi trang WordPress -> 1 file .html (trang chủ = index.html, hồ sơ Provider = provider-<slug>.html).
- CSS/JS của child theme -> css/, js/; ảnh trong Thư viện -> img/.
- Link giữa các trang đổi thành đường dẫn tương đối; tham số ?game=..., ?voi=... bị bỏ (bản tĩnh không lọc được).
"""
import os
import re
import sys
import urllib.parse
import urllib.request
from collections import deque

SITE = 'http://tmdt.test'
OUT = sys.argv[1]
os.makedirs(OUT, exist_ok=True)


def fetch(url):
    with urllib.request.urlopen(url, timeout=30) as r:
        return r.read()


def page_file(path):
    """/thue-partner/ -> thue-partner.html; /provider/x/ -> provider-x.html; / -> index.html."""
    p = path.strip('/')
    if not p:
        return 'index.html'
    return p.replace('/', '-') + '.html'


def is_page(path):
    return not re.match(r'^/(wp-|xmlrpc|feed|comments|\?)', path) and not re.search(r'\.\w{2,4}$', path)


def asset_file(path):
    """Đường dẫn file tài nguyên trong bộ tĩnh."""
    name = os.path.basename(path)
    if '/woodmart-child/assets/css/' in path:
        return 'css/' + name
    if '/woodmart-child/assets/js/' in path:
        return 'js/' + name
    if '/uploads/' in path or re.search(r'\.(png|jpe?g|webp|gif|svg)$', path):
        return 'img/' + name
    return 'vendor/' + os.path.basename(os.path.dirname(path)) + '-' + name


assets = {}  # đường dẫn trên site -> file trong bộ tĩnh
pages = {}   # đường dẫn trang -> html đã xử lý

DROP_HEAD = re.compile(
    r'<link[^>]+rel=["\'](?:alternate|https://api\.w\.org/|EditURI|canonical|shortlink)["\'][^>]*>\s*'
    r'|<script type="speculationrules">.*?</script>\s*',
    re.S,
)
URL_RE = re.compile(r'(?:https?:)?//tmdt\.test(/[^"\'\s<>)]*)?')


def rewrite(html, queue):
    html = DROP_HEAD.sub('', html)

    def repl(m):
        raw = m.group(1) or '/'
        raw = raw.replace('&#038;', '&').replace('&amp;', '&')
        parts = urllib.parse.urlsplit(raw)
        path = urllib.parse.unquote(parts.path) or '/'
        frag = ('#' + parts.fragment) if parts.fragment else ''
        if is_page(path):
            if path not in pages:
                queue.append(path)
                pages[path] = None
            return page_file(path) + frag
        if path.endswith('/'):
            return '#'
        if path.startswith('/wp-content/') or path.startswith('/wp-includes/'):
            assets.setdefault(path, asset_file(path))
            return assets[path]
        return '#'

    return URL_RE.sub(repl, html)


queue = deque(['/'])
pages['/'] = None
while queue:
    path = queue.popleft()
    try:
        html = fetch(SITE + urllib.parse.quote(path)).decode('utf-8')
    except Exception as e:  # noqa: BLE001
        print('LỖI', path, e)
        pages.pop(path, None)
        continue
    pages[path] = rewrite(html, queue)

for path, html in pages.items():
    if html is None:
        continue
    with open(os.path.join(OUT, page_file(path)), 'w', encoding='utf-8', newline='\n') as f:
        f.write(html)
    print('trang', page_file(path))

for path, local in assets.items():
    dest = os.path.join(OUT, local)
    os.makedirs(os.path.dirname(dest), exist_ok=True)
    data = fetch(SITE + urllib.parse.quote(path))
    with open(dest, 'wb') as f:
        f.write(data)
    print('tệp ', local)

print('Xong:', sum(1 for h in pages.values() if h), 'trang,', len(assets), 'tệp')
