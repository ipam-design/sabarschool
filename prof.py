import time
import numpy as np
from PIL import Image

t = time.time()
im = Image.open("/home/ipam/.hermes/cache/scratch/shot.png").convert("RGB")
img = np.asarray(im, dtype=np.uint8)
print("open %.2f" % (time.time()-t))
h, w = img.shape[:2]
step = max(1, int((h * w) / 400_000))
pix = img[::step, ::step].reshape(-1, 3)
print("pix", pix.shape)
t = time.time()
pal = Image.fromarray(pix.astype(np.uint8)).convert("P", palette=Image.ADAPTIVE, colors=24)
print("adaptive %.2f" % (time.time()-t))
t = time.time()
arr = np.asarray(pal.convert("RGB")).reshape(-1, 3)
print("toRGB %.2f" % (time.time()-t), arr.shape)

def lab(rgb_f):
    v = rgb_f / 255.0
    v = np.where(v > 0.04045, ((v + 0.055) / 1.055) ** 2.4, v / 12.92)
    m = np.array([[0.4124, 0.3576, 0.1805],
                  [0.2126, 0.7152, 0.0722],
                  [0.0193, 0.1192, 0.9505]]) @ v.T
    x, y, z = m[0] / 0.95047, m[1], m[2] / 1.08883
    f = lambda tt: np.where(tt > 0.008856, np.cbrt(tt), 7.787 * tt + 16 / 116)
    fx, fy, fz = f(x), f(y), f(z)
    return np.stack([116 * fy - 16, 500 * (fx - fy), 200 * (fy - fz)], axis=-1)

t = time.time()
L = lab(pix.astype(float))
print("lab full %.2f" % (time.time()-t), L.shape)
