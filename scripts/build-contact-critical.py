#!/usr/bin/env python3
"""Contact critical CSS (child 1.5.1).
WPForms and our form styles load asynchronously (Velocity), so the form moved when they arrived
(desktop CLS 0.028). This keeps every rule from wpforms-full (modern + pro), intl-tel-input and
child.css whose classes/ids all appear in the Contact page HTML, plus the .nav-dropdown rules, and
writes assets/build/critical-contact.min.css = critical-inner + those rules.
Inputs (download first, e.g. with curl from staging): contact.html, wpf.css, wpfpro.css, iti.css in ./contact/.
Run after scripts/build-assets.py whenever the form or its CSS changes.
"""
import re,sys
h=open('contact/contact.html').read()
classes=set()
for m in re.finditer(r'class=["\']([^"\']*)["\']',h): classes.update(m.group(1).split())
ids=set(re.findall(r'id=["\']([^"\']+)["\']',h))
def blocks(css):
    i,n=0,len(css)
    while i<n:
        j=css.find('{',i)
        if j<0: return
        pre=css[i:j].strip(); d,k=1,j+1
        while k<n and d:
            d+={'{':1,'}':-1}.get(css[k],0); k+=1
        yield pre,css[j+1:k-1]; i=k
STATE=re.compile(r':(?:hover|focus|focus-visible|focus-within|active|visited|checked|disabled|invalid)\b|::?-(?:webkit|moz|ms)-')
def selok(s):
    s=s.strip()
    if not s or STATE.search(s): return False
    for c in re.findall(r'\.([\w-]+)',s):
        if c not in classes: return False
    for i in re.findall(r'#([\w-]+)',s):
        if i not in ids: return False
    return True
def crit(css):
    out=[]
    for pre,body in blocks(css):
        if pre.startswith('@media') or pre.startswith('@supports'):
            inner=crit(body)
            if inner: out.append(pre+'{'+inner+'}')
        elif pre.startswith('@'):
            continue
        else:
            sels=[s for s in pre.split(',') if selok(s)]
            if sels: out.append(','.join(s.strip() for s in sels)+'{'+body+'}')
    return ''.join(out)
def mini(s):
    s=re.sub(r'/\*.*?\*/','',s,flags=re.S); s=re.sub(r'\s+',' ',s); s=re.sub(r'\s*([{};,>])\s*',r'\1',s); return s.replace(';}','}').strip()
parts=[]
for f in ['contact/wpf.css','contact/wpfpro.css','contact/iti.css']:
    c=crit(mini(open(f).read())); print(f.split('/')[-1],len(c)); parts.append(c)
child=open('wp-content/themes/awivest-child/assets/css/child.css').read()
c=crit(mini(child)); print('child',len(c)); parts.append(c)
proto=open('wp-content/themes/awivest-child/assets/css/prototype.css').read()
# contact-section rules from prototype not already in critical-inner
c2=crit(mini(proto)); print('proto (all used on contact)',len(c2))
nav=''.join(m.group(0) for m in re.finditer(r'[^{}]*nav-dropdown[^{}]*\{[^{}]*\}',c2))
B='wp-content/themes/awivest-child/assets/build/'
out=open(B+'critical-inner.min.css').read()+''.join(parts)+nav
open(B+'critical-contact.min.css','w').write(out)
print('critical-contact.min.css',len(out))
