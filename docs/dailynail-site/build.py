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

FACEBOOK='https://www.facebook.com/p/Daily-Nails-100067800857964/'
YELP='https://www.yelp.com/biz/daily-nails-gray'
# ---------- text ----------
def rewrite_text(t,page):
    t=re.sub(r'<!-- Mirrored from[^>]*-->\n?','',t)
    t=re.sub(r'\s*<link rel="apple-touch-icon[^>]*>','',t)
    t=re.sub(r'\s*<script[^>]*freevisitorcounters[^>]*></script>','',t)
    t=t.replace('&#39;',"'")
    t=re.sub(r'href="page-[a-z-]+\.html"','href="#"',t)
    t=re.sub(r'href="https://www\.facebook\.com/[^"]*"','href="%s"'%FACEBOOK,t)
    t=re.sub(r'href="https://www\.yelp\.com/[^"]*"','href="%s"'%YELP,t)
    t=t.replace('Monday - Friday: 10:00am - 7:00pm<br />Saturday: 10:00am - 7:00pm<br />Sunday: 11:00am - 6:00pm','Monday - Saturday: 9:00am - 7:00pm<br />Sunday: Closed')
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
leftovers=re.compile(r"sindy|fredericksburg|22407|southpoint|myesalon|spacepos|DQBN|540-|540\d{7}",re.I)

def js_patch(txt,name):
    if name.endswith('.js') and 'dealprocess.aspx' in txt:
        # 12072026 These calls went to the original salon's ASP.NET backend. No backend yet: the request is skipped silently.
        txt=txt.replace('$.ajax(','(function(){return {};})(')
    if name=='flyer.js':
        txt=txt.replace('fLoadFlyer();','/* fLoadFlyer(); no backend yet */',1)
    if name=='theme.css':
        txt+='''

/* 12072026 Mobile header: logo centred between the page edges (iPhone 16 Pro Max is 440px wide); the menu button keeps the right corner. */
@media (max-width: 991.98px) {
	.sk__mobile-main-logo { left: 0 !important; right: 0; width: 100%; text-align: center; pointer-events: none; }
	.sk__mobile-main-logo img { display: inline-block; width: auto !important; max-width: 56vw; height: 72px !important; margin: 6px auto 0 !important; padding-left: 0 !important; pointer-events: auto; }
}
'''
        txt+='''
/* 12112026 Floating widgets on narrow screens: Sign Up sits bottom right so it never covers the quick menu; the social bar is dropped (the same links are in the menu and footer). */
@media (max-width: 768px) {
	#subbar { top: auto; bottom: 80px; right: 8px; transform: none; -webkit-transform: none; border: 1px solid #fff; border-radius: 4px; }
}
@media (max-width: 1199.98px) {
	.groupfbye { display: none; }
}
'''
        txt=txt.replace('height: 140px;\n\twidth: 55px;','height: auto;\n\twidth: 55px;',1)
    if name=='notification.js':
        # 12072026 The deal banner came from the original salon's ASP.NET backend; no backend yet, so it is not requested.
        # 12112026 jQuery show() forced display:block when the width without the scrollbar was <=768 but the CSS breakpoint did not match; let CSS decide.
        txt=re.sub(r'if \(\$\(this\)\.scrollTop\(\) > 10\) \{.*?\n    \}\n(?=\}\);)',lambda m:'$(".groupmenu_m").css("display", $(this).scrollTop() > 10 ? "none" : "");\n',txt,count=1,flags=re.S)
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

NOT_FOUND_CSS='''<style>
.dn-404{min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:140px 20px 80px;background:radial-gradient(ellipse at 50% 38%,#ffffff 0%,#e9f3fc 55%,#d3e6f7 100%);overflow:hidden}
.dn-404 .dn-code{font-family:'Syncopate',sans-serif;font-weight:700;line-height:.9;letter-spacing:-.02em;font-size:clamp(7rem,30vw,24rem);margin:0;background:linear-gradient(120deg,#1e6fb8 0%,#2e96dc 55%,#ff8f2a 100%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;filter:drop-shadow(0 18px 24px rgba(30,111,184,.28))}
.dn-404 h1{font-family:'Poppins',sans-serif;font-weight:600;font-size:clamp(1.25rem,3.2vw,2rem);color:#14416b;margin:.4em 0 .2em}
.dn-404 p{font-family:'Lato',sans-serif;color:#4a6a86;font-size:1.1rem;max-width:560px;margin:0 auto 1.8rem}
.dn-404 .dn-btn{display:inline-block;font-family:'Poppins',sans-serif;font-weight:600;letter-spacing:.06em;text-transform:uppercase;text-decoration:none;color:#fff;background:#1e6fb8;padding:14px 36px;border-radius:40px;border-bottom:3px solid #ff8f2a;box-shadow:0 10px 24px rgba(30,111,184,.35);transition:transform .2s,background .2s}
.dn-404 .dn-btn:hover{background:#185a96;transform:translateY(-2px);color:#fff}
</style>'''
NOT_FOUND_BODY=NOT_FOUND_CSS+'''
<section class="dn-404">
	<div class="dn-code">404</div>
	<h1>Oops! This page could not be found.</h1>
	<p>The page may have been moved or no longer exists. Let us take you back to Daily Nails.</p>
	<a class="dn-btn" href="/">Back to Home</a>
</section>
'''
ga=''
for l in open(REPO+'/.env'):
    if l.startswith('PUBLIC_GA_MEASUREMENT_ID='): ga=l.split('=',1)[1].strip()
def plain(h): return h.replace('{{env:PUBLIC_GA_MEASUREMENT_ID}}',ga)   # 404 is served as a static file: no placeholder replacement there
head=re.sub(r'<title>.*?</title>','<title>404 Page Not Found | Daily Nails of Gray, ME 04039</title>',blocks['head contact'],flags=re.S)
head=re.sub(r'(<meta name="description" content=")[^"]*','\\1Page not found. Daily Nails, 15 Main St, Gray, ME 04039.',head)
head=head.replace('</head>','<meta name="robots" content="noindex"></head>',1)
parts=[head,blocks[pages['contact']['blocks'][1]],NOT_FOUND_BODY,blocks[pages['contact']['blocks'][3]],blocks[pages['contact']['blocks'][4]]]
blocks['404']=plain(''.join(parts))
pages['404-page']=dict(name='404 Page',title='404 Page Not Found | Daily Nails',description='Page not found',keywords='',blocks=['404'])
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
