from PIL import Image, ImageFilter, ImageEnhance
import os

path = "C:/Users/Fuzzy/Desktop/NEw Gym project/assets/images/friend.jpg"
img = Image.open(path)

w, h = img.size
target = 3840
if w >= h:
    new_w = target
    new_h = int(h * target / w)
else:
    new_h = target
    new_w = int(w * target / h)

img = img.resize((new_w, new_h), Image.LANCZOS)

img = img.filter(ImageFilter.UnsharpMask(radius=1.5, percent=80, threshold=2))

enhancer = ImageEnhance.Sharpness(img)
img = enhancer.enhance(1.3)

out = path.replace('.jpg', '-4k.jpg').replace('.png', '-4k.png')
img.save(out, quality=95, subsampling=0)
print(f"Saved: {out} ({new_w}x{new_h})")
