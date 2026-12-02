#!/usr/bin/env python3
"""AWIVEST Child asset build (child 1.5.0, adapted from smilecommunitycentre.org scripts/build-critical-css.py).

1. Minify assets/css/prototype.css and child.css -> *.min.css (rcssmin if installed, else a safe regex minifier).
2. Critical CSS: keep only rules that style the first screen (base elements, top bar, header/nav,
   buttons, home hero + stats, inner page hero/breadcrumbs, mobile bottom nav). Whole @media blocks
   are kept around matching rules; hover/focus/open states and @keyframes are left to the full CSS.
   Output: assets/build/critical-home.min.css and critical-inner.min.css.
3. Responsive images: -640 and -1100 WebP variants of the four large photos.
Run: python3 scripts/build-assets.py
"""
import os, re
from PIL import Image
T = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', 'wp-content', 'themes', 'awivest-child')
CSS = os.path.join(T, 'assets', 'css'); BUILD = os.path.join(T, 'assets', 'build'); IMG = os.path.join(T, 'assets', 'img')
os.makedirs(BUILD, exist_ok=True)
try:
    import rcssmin
    def minify(s): return rcssmin.cssmin(s)
except ImportError:
    def minify(s):
        s = re.sub(r'/\*.*?\*/', '', s, flags=re.S)
        s = re.sub(r'\s+', ' ', s)
        s = re.sub(r'\s*([{};,>])\s*', r'\1', s)
        return s.replace(';}', '}').strip()
mins = {}
for name in ('prototype', 'child'):
    src = open(os.path.join(CSS, name + '.css'), encoding='utf-8').read()
    m = minify(src); mins[name] = m
    open(os.path.join(CSS, name + '.min.css'), 'w', encoding='utf-8').write(m)
    print('%s.css %d -> %s.min.css %d bytes' % (name, len(src), name, len(m)))

def blocks(css):
    i, n = 0, len(css)
    while i < n:
        j = css.find('{', i)
        if j < 0: return
        pre = css[i:j].strip(); d, k = 1, j + 1
        while k < n and d:
            d += {'{': 1, '}': -1}.get(css[k], 0); k += 1
        yield pre, css[j + 1:k - 1]; i = k

ELEM = re.compile(r'^(?:\*|html|body|:root|main|section|header|nav|h[1-3]|p|a|img|svg|picture|button|ul|li)(?:::?(?:before|after|selection))?$')
COMMON = r'wrap|navin|nav|navlinks|nav-[a-z-]+|brand[a-z-]*|menu-toggle|mobile-nav[a-z-]*|mobile-bottom-nav[a-z-]*|topbar[a-z-]*|social|btn[a-z-]*|page|active|no-js|skip-link|screen-reader-text|eyebrow|crumb[a-z-]*'
COMP = {
    'home': re.compile(r'\.(?:' + COMMON + r'|hero[a-z-]*|circle-stamp|float-card|stats?|stats-grid|num)(?![\w-])'),
    'inner': re.compile(r'\.(?:' + COMMON + r'|page-hero[a-z-]*|section-head|lead)(?![\w-])'),
}
STATE = re.compile(r':(?:hover|focus|focus-visible|focus-within|active|visited)\b|\.open\b|\.is-open\b|\[aria-expanded=.?true|\[open\]')
SKIPSEL = re.compile(r'#(?:contact|portal|gallery|events|investments)\b.*\.(?:card|filter)|\.wpforms|\.awivest-')

def keep(pre, kind):
    out = []
    for raw in pre.split(','):
        sel = raw.strip()
        if not sel or STATE.search(sel) or SKIPSEL.search(sel): continue
        bare = re.sub(r'^(?:html|body)(?:[.#][\w-]+)*\s+', '', sel)
        if ELEM.match(bare):
            out.append(sel); continue
        # every compound in the selector must belong to first-screen components or plain elements/ids
        parts = [p for p in re.split(r'\s*[>+~]\s*|\s+', bare) if p]
        ok = True
        for p in parts:
            p2 = re.sub(r'::?(?:before|after)$', '', p)
            if ELEM.match(p2) or re.fullmatch(r'#[\w-]+', p2) or re.fullmatch(r'section\.page(?:\.active)?|\.page(?:\.active)?', p2):
                continue
            if not COMP[kind].search(p2): ok = False; break
        if ok and any(COMP[kind].search(p) for p in parts): out.append(sel)
    return ','.join(out)

def critical(css, kind):
    out = []
    for pre, body in blocks(css):
        if pre.startswith('@font-face') or pre.startswith('@charset'): out.append(pre + '{' + body + '}')
        elif pre.startswith(('@media', '@supports', '@layer')):
            if 'print' in pre and 'screen' not in pre: continue
            inner = critical(body, kind)
            if inner: out.append(pre + '{' + inner + '}')
        elif pre.startswith('@'): continue
        else:
            s = keep(pre, kind)
            if s: out.append(s + '{' + body + '}')
    return ''.join(out)

full = mins['prototype'] + mins['child']
for kind in ('home', 'inner'):
    c = critical(full, kind)
    open(os.path.join(BUILD, 'critical-%s.min.css' % kind), 'w', encoding='utf-8').write(c)
    print('critical-%s.min.css %d bytes' % (kind, len(c)))

for name in ('investments-bg-1', 'investments-bg-2', 'community-investment-discussion', 'about-professional-woman'):
    src = os.path.join(IMG, name + '.webp'); im = Image.open(src)
    for w in (640, 1100):
        dst = os.path.join(IMG, '%s-%d.webp' % (name, w))
        v = im if im.width <= w else im.resize((w, round(im.height * w / im.width)), Image.LANCZOS)
        v.save(dst, 'WEBP', quality=68 if w == 640 else 66, method=6)
        print(os.path.basename(dst), v.size, os.path.getsize(dst))
