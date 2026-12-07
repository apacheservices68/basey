import re, os, json, shutil, colorsys, hashlib, posixpath, urllib.parse
SITE='site'; REPO='/media/apache/ddafa6f5-ca81-4583-b6cc-9e6d0f600541/home/apacheservices68/code/me/php/centralize'
STORAGE=REPO+'/storage/web/dailynail'; STORAGE_URL='http://storage.yii2-starter-kit.localhost/dailynail'
MAP=json.load(open(REPO+'/console/runtime/dailynail/map.json'))
ORIG2NEW=dict(l.rstrip('\n').split('\t') for l in open('build/map.tsv'))
for n in ('logo-normal','logo-mobile','logo-footer'): ORIG2NEW[f'assets/images/{n}.webp']=n+'.png'
ORIG2NEW['assets/images/favicon.webp']='favicon.png'
BRAND='Daily Nails'; CITY='Gray, ME 04039'; STREET='15 Main St'; PHONE_TXT='(207) 657-1019'; PHONE_TEL='2076571019'
GOOGLE='https://www.google.com/search?q=daily+nails+gray+maine&oq=daily+nails+gray'
MAPS='https://www.google.com/maps?q=15+Main+St,+Gray,+ME+04039&output=embed'

# ---------- colours ----------
def conv(r,g,b):
    h,s,v=colorsys.rgb_to_hsv(r/255,g/255,b/255); h*=360
    if s>0.40 and (h<=12 or h>=335): h=(h+212)%360            # red / crimson / pink-red -> ocean blue
    elif s>0.45 and 36<=h<=62: h=26                              # gold -> orange (contrast to blue)
    else: return None
    r,g,b=colorsys.hsv_to_rgb(h/360,s,v); return round(r*255),round(g*255),round(b*255)
def recolor_text(t):
    def hexrep(m):
        raw=m.group(1); full=''.join(c*2 for c in raw) if len(raw)==3 else raw
        c=conv(*[int(full[i:i+2],16) for i in (0,2,4)])
        if not c: return m.group(0)
        out='#%02x%02x%02x'%c
        return out
    t=re.sub(r'#([0-9a-fA-F]{6}|[0-9a-fA-F]{3})\b(?![0-9a-fA-F])',hexrep,t)
    def rgbrep(m):
        c=conv(int(m.group(2)),int(m.group(3)),int(m.group(4)))
        return m.group(0) if not c else f'{m.group(1)}({c[0]},{c[1]},{c[2]}'
    t=re.sub(r'(rgba?)\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)',rgbrep,t)
    # 12072026 The purple/pink/orange text gradient of the theme becomes blue/cyan/orange.
    for old,new in (('129,21,255','30,111,184'),('255,42,208','46,150,220'),('216, 95, 163','46,150,220'),('216,95,163','46,150,220'),('#8115ff','#1e6fb8'),('#ff2ad0','#2e96dc'),('#d85fa3','#2e96dc'),('#3cbecb','#e19047')):
        t=t.replace(old,new)  # 12072026 #e19047: icon links blend with `difference` on white, so orange there shows as blue
    return t

# ---------- images ----------
def img_url(rel):
    rel=posixpath.normpath(rel)
    if rel in ORIG2NEW and ORIG2NEW[rel] in MAP: return MAP[ORIG2NEW[rel]]['webp']
    alt=re.sub(r'\.(jpg|jpeg)$','.webp',rel)
    if alt in ORIG2NEW and ORIG2NEW[alt] in MAP: return MAP[ORIG2NEW[alt]]['webp']
    return None
def rewrite_css_urls(css,cssdir):
    def rep(m):
        u=m.group(2).strip()
        if u.startswith(('http','data:','//')): return m.group(0)
        rel=posixpath.normpath(posixpath.join(cssdir,urllib.parse.unquote(u.split('?')[0].split('#')[0])))
        new=img_url(rel)
        return f"url('{new}')" if new else m.group(0)
    return re.sub(r'''url\(\s*(['"]?)([^)'"]+)\1\s*\)''',rep,css)
def rewrite_html_assets(t):
    def attr(m):
        a,q,u=m.group(1),m.group(2),m.group(3)
        if u.startswith(('http','data:','//','#','tel:','mailto:','/')): return m.group(0)
        clean=urllib.parse.unquote(u.split('?')[0])
        new=img_url(clean)
        if new: return f'{a}={q}{new}{q}'
        if re.match(r'(assets|party|fonts)/',clean): return f'{a}={q}{STORAGE_URL}/{u}{q}'
        return m.group(0)
    t=re.sub(r'''\b(src|href|data-src|data-bg|data-background|data-image|poster|content)=(["'])([^"']+)\2''',attr,t)
    return rewrite_css_urls(t,'')

# ---------- text ----------
def rewrite_text(t,page):
    t=re.sub(r'<!-- Mirrored from[^>]*-->\n?','',t)
    t=re.sub(r'\s*<link rel="apple-touch-icon[^>]*>','',t)
    t=re.sub(r'\s*<script[^>]*freevisitorcounters[^>]*></script>','',t)
    t=t.replace('&#39;',"'")
    t=re.sub(r'href="page-[a-z-]+\.html"','href="#"',t)
    t=re.sub(r'\s*<a [^>]*href="https://www\.(?:facebook|yelp)\.com[^>]*>.*?</a>','',t,flags=re.S)
    t=re.sub(r'href="https://www\.google\.com/search\?[^"]*"',f'href="{GOOGLE}"',t)
    t=re.sub(r'<iframe src="https://www\.google\.com/maps/embed[^"]*"',f'<iframe src="{MAPS}"',t)
    t=t.replace('https://sindynailsandspa.com/','/')
    t=re.sub(r'href="https://(?:egift\.myesalon|booking\.spacepos)\.net?[^"]*"','href="#"',t)
    t=re.sub(r'href="https://egift\.myesalon\.com[^"]*"','href="#"',t)
    t=re.sub(r'href="https://booking\.spacepos\.net[^"]*"','href="#"',t)
    t=re.sub(r'(<div class="groupfbye">\s*)(?:<div class="line3"></div>\s*)+',r'\1',t)
    t=t.replace('tel:5408919999','tel:'+PHONE_TEL).replace('540-891-9999',PHONE_TXT)
    t=t.replace('10105 Southpoint Pkwy<br />\n                                    Fredericksburg, VA 22407','%s<br />\n                                    Gray, ME 04039'%STREET)
    t=re.sub(r'10105 Southpoint Pkwy(\s*<br\s*/>\s*)Fredericksburg, VA 22407',STREET+r'\1Gray, ME 04039',t)
    t=t.replace('Spa Salon 22407','Nail Salon 04039')
    t=re.sub(r"Sindy's Nails [Aa]nd Spa 2 of Fredericksburg, VA( 22407)?",f'{BRAND} of Gray, ME 04039',t)
    t=re.sub(r"Sindy's Nails [Aa]nd Spa 2 located in Fredericksburg, VA 22407",f'{BRAND} located in Gray, ME 04039',t)
    t=re.sub(r"Sindy's<br />\s*Nails And Spa 2","Daily<br /> Nails",t)
    t=re.sub(r"Sindy's Nails [Aa]nd Spa 2",BRAND,t)
    t=re.sub(r"SINDY'S","DAILY",t)
    t=t.replace('G-DQBN3RXT8L','{{env:PUBLIC_GA_MEASUREMENT_ID}}')
    # internal links -> CMS urls
    def link(m):
        u=m.group(2)
        if u in ('index.html','index','/'): return f'href={m.group(1)}/{m.group(1)}'.replace(f'/{m.group(1)}','/')+m.group(1)
        return m.group(0)
    for p in ['services','deals','happy-hour','gallery','employment','party','promotion','contact','sign-up']:
        t=re.sub(r'''href=(["'])%s(\?[^"']*)?(#[^"']*)?\1'''%re.escape(p),lambda m:f'href={m.group(1)}/{p}.htm{m.group(2) or ""}{m.group(3) or ""}{m.group(1)}',t)
    t=re.sub(r'''href=(["'])index\.html\1''',r'href=\1/\1',t)
    t=re.sub(r'<form([^>]*)\saction="[^"]*"',r'<form\1 action="#"',t)
    t=re.sub(r'<form(?![^>]*onsubmit)',r'<form onsubmit="return false;"',t)
    return t
leftovers=re.compile(r"sindy|fredericksburg|22407|southpoint|myesalon|spacepos|DQBN|yelp\.com|facebook\.com|540-|540\d{7}",re.I)

def js_patch(txt,name):
    if name.endswith('.js') and 'dealprocess.aspx' in txt:
        # 12072026 These calls went to the original salon's ASP.NET backend. No backend yet: the request is skipped silently.
        txt=txt.replace('$.ajax(','(function(){return {};})(')
    if name=='flyer.js':
        txt=txt.replace('fLoadFlyer();','/* fLoadFlyer(); no backend yet */',1)
    if name=='theme.css':
        txt=txt.replace('height: 140px;\n\twidth: 55px;','height: auto;\n\twidth: 55px;',1)
    if name=='notification.js':
        # 12072026 The deal banner came from the original salon's ASP.NET backend; no backend yet, so it is not requested.
        txt=txt.replace('fLoadNotification();','/* fLoadNotification(); no backend yet */',1)
        txt=txt.replace("Sindy's+Nails+10105+Southpoint+Pkwy+Fredericksburg+VA+22407","Daily+Nails+15+Main+St+Gray+ME+04039")
    return txt

# ---------- split ----------
names=['index','services','deals','happy-hour','gallery','employment','party','promotion','contact','sign-up']
def slug_of(n): return 'home' if n=='index' else n
blocks={}; pages={}; shared={}
def put(kind,page,html):
    key=hashlib.md5(re.sub(r'\s+',' ',html).encode()).hexdigest()
    if (kind,key) not in shared:
        shared[(kind,key)]=f'{kind} {slug_of(page)}'; blocks[shared[(kind,key)]]=html
    return shared[(kind,key)]
for n in names:
    t=open(f'{SITE}/{n}.html',encoding='utf-8-sig',errors='ignore').read()
    t=rewrite_html_assets(rewrite_text(recolor_text(t),n))
    t=re.sub(r'(<link[^>]*rel="icon"[^>]*>)',r'\1',t)
    b=re.search(r'<body[^>]*>',t); nav=t.index('</nav>',b.end())+6; fs=t.index('<footer',nav); fe=t.index('</footer>',fs)+9
    title=re.search(r'<title>(.*?)</title>',t,re.S).group(1).strip()
    desc=(re.search(r'<meta name="description" content="([^"]*)"',t) or [0,''])[1]; kw=(re.search(r'<meta name="keywords" content="([^"]*)"',t) or [0,''])[1]
    parts=[('head',t[:b.end()]),('header',t[b.end():nav]),('content',t[nav:fs]),('footer',t[fs:fe]),('scripts',t[fe:])]
    names_=[]
    for kind,html in parts:
        names_.append(f'{kind} {slug_of(n)}' if kind in ('head','content') else put(kind,n,html))
        if kind in ('head','content'): blocks[names_[-1]]=html
    pages[slug_of(n)]=dict(name=slug_of(n).replace('-',' ').title(),title=title,description=desc,keywords=kw,blocks=names_)
    for k,h in parts:
        for m in leftovers.finditer(h): print('LEFTOVER',n,k,h[max(0,m.start()-50):m.end()+40].replace('\n',' '))
json.dump(dict(blocks=blocks,pages=pages),open(REPO+'/console/runtime/dailynail/site.json','w'),ensure_ascii=False)
print(len(blocks),'blocks',len(pages),'pages')

# ---------- static files ----------
shutil.rmtree(STORAGE,ignore_errors=True)
skip_img=set(ORIG2NEW)
for root,_,files in os.walk(SITE):
    for f in files:
        rel=os.path.relpath(os.path.join(root,f),SITE).replace(os.sep,'/')
        if rel.endswith('.html') or rel in skip_img: continue
        dst=os.path.join(STORAGE,rel); os.makedirs(os.path.dirname(dst),exist_ok=True)
        src=os.path.join(root,f)
        if rel.endswith(('.css','.js')) and '.min.' not in f and not rel.startswith('assets/vendor'):
            txt=open(src,encoding='utf-8-sig',errors='ignore').read()
            if rel.endswith('.css'): txt=js_patch(rewrite_css_urls(recolor_text(txt),posixpath.dirname(rel)),f)
            else: txt=js_patch(recolor_text(txt),f)
            open(dst,'w',encoding='utf-8').write(txt)
        elif rel.endswith('.css'):
            txt=open(src,encoding='utf-8-sig',errors='ignore').read(); open(dst,'w',encoding='utf-8').write(recolor_text(rewrite_css_urls(txt,posixpath.dirname(rel))))
        else: shutil.copy(src,dst)
for root,_,files in os.walk(STORAGE):
    for f in files:
        if f.endswith(('.css','.js')):
            for m in leftovers.finditer(open(os.path.join(root,f),encoding='utf-8',errors='ignore').read()): print('STATIC-LEFTOVER',f,m.group(0))
