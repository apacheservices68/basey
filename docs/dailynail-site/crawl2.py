import re, os, urllib.request, urllib.parse
from concurrent.futures import ThreadPoolExecutor
BASE='https://sindynailsandspa.com/'; UA={'User-Agent':'Mozilla/5.0 (X11; Linux x86_64) Chrome/130'}
EXT=r'(?:webp|jpg|jpeg|png|gif|svg|css|js|woff2?|ttf|eot|otf|mp4|ico)'
def candidates(path,text):
    out=set()
    for rx in (r'''["'(=\s]((?:\.\./|\./)*[A-Za-z0-9_./%-]*[A-Za-z0-9_%-]+\.EXTX)(?=["')?#\s;,])'''.replace('EXTX',EXT),):
        for m in re.finditer(rx,text): out.add(m.group(1))
    res=set()
    for u in out:
        if u.startswith(('http','//','data:')) : continue
        u=urllib.parse.unquote(u)
        rel=os.path.normpath(os.path.join(os.path.dirname(path),u)) if u.startswith('.') or path.endswith(('.css',)) else os.path.normpath(u)
        if not rel.startswith('..'): res.add(rel)
    return res
def get(rel):
    p=os.path.join('site',rel)
    if os.path.exists(p): return rel,True
    try:
        d=urllib.request.urlopen(urllib.request.Request(BASE+urllib.parse.quote(rel),headers=UA),timeout=25).read()
    except Exception as e:
        return rel,False
    os.makedirs(os.path.dirname(p),exist_ok=True); open(p,'wb').write(d); return rel,True
tried=set(); bad=set()
for rnd in range(5):
    todo=set()
    for root,_,files in os.walk('site'):
        for f in files:
            if f.endswith(('.html','.css','.js')) and not f.endswith('.min.js'):
                path=os.path.relpath(os.path.join(root,f),'site')
                try: todo|=candidates(path,open(os.path.join(root,f),encoding='utf-8',errors='ignore').read())
                except: pass
    todo-=tried
    if not todo: break
    tried|=todo
    with ThreadPoolExecutor(12) as ex:
        for rel,ok in ex.map(get,sorted(todo)):
            if not ok: bad.add(rel)
    print('round',rnd,len(todo),'bad',len(bad),flush=True)
open('bad.txt','w').write('\n'.join(sorted(bad)))
