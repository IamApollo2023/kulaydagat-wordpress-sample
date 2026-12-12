# Cuts the studio portraits out of their backgrounds (rembg, runs locally).
import sys
from rembg import remove, new_session
from PIL import Image
s = new_session("isnet-general-use", providers=["CPUExecutionProvider"])
for src, dst in zip(sys.argv[1::2], sys.argv[2::2]):
    im = Image.open(src).convert("RGB")
    out = remove(im, session=s)
    out = out.crop(out.getbbox())
    out.save(dst)
    print(dst, out.size)
