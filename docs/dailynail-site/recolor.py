import os, numpy as np
from PIL import Image
SRC='site'; OUT='build/img'; os.makedirs(OUT,exist_ok=True)
SHIFT=212  # degrees: red 0 -> ocean blue 212
def recolor(im):
    a=np.asarray(im.convert('RGB').convert('HSV')).astype(np.float32)
    h=a[...,0]*360/255; s=a[...,1]/255
    # 12072026 Only vivid reds: skin and hair (hue 8-30, saturation under 0.65) must stay untouched.
    signed=np.where(h>180,h-360,h)
    wh=np.where(signed>=0,np.clip(1-np.maximum(0,signed-5)/9,0,1),np.clip(1-np.maximum(0,-signed-15)/20,0,1))
    ws=np.clip((s-0.62)/0.18,0,1)
    v=a[...,2]/255
    ws=ws*np.clip((v-0.18)/0.12,0,1)
    w=(wh*ws)[...,None]
    shifted=a.copy(); shifted[...,0]=((h+SHIFT)%360)*255/360
    out=a*(1-w)+shifted*w
    # hue wraps: use shifted hue where weight > .5 to avoid averaging across the circle
    out[...,0]=np.where(w[...,0]>0.5,shifted[...,0],a[...,0])
    return Image.fromarray(out.round().astype('uint8'),'HSV').convert('RGB')
skip=('css/images','lightbox','spinner.gif','ajax-loader','vendor')
log=[]
for l in open('imgs.txt'):
    p=l.strip()
    if any(k in p for k in skip) or p.startswith('assets/images/logo-') or p.endswith('favicon.webp'): continue
    im=Image.open(os.path.join(SRC,p)); has_alpha=im.mode in ('RGBA','LA','P') and im.convert('RGBA').getextrema()[3][0]<250
    rgb=recolor(im.convert('RGBA').convert('RGB')) if not has_alpha else None
    rel=p[len('assets/images/'):]; base=os.path.splitext(rel)[0].replace('/','__')
    if has_alpha:
        rgba=im.convert('RGBA'); r=recolor(rgba); r.putalpha(rgba.getchannel('A')); name=base+'.png'; r.save(os.path.join(OUT,name),optimize=True)
    else:
        name=base+'.jpg'; rgb.save(os.path.join(OUT,name),quality=88,optimize=True,progressive=True)
    log.append((p,name))
open('build/map.tsv','w').write('\n'.join(a+'\t'+b for a,b in log))
print(len(log),'images')
