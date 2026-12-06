"""Lossless PNG optimisation for the captured screenshots.

Usage (from the repository root):
  python3 scripts/screenshots/optimize.py            # optimise output/*.png in place
  python3 scripts/screenshots/optimize.py --install  # also copy them to .wordpress-org/

Only lossless steps (no colour reduction), so text stays sharp. Metadata is dropped.
Needs Pillow (python3 -m pip install pillow).
"""
import pathlib
import shutil
import sys

from PIL import Image

HERE = pathlib.Path(__file__).resolve().parent
OUT = HERE / 'output'
ASSETS = HERE.parent.parent / '.wordpress-org'

files = sorted(OUT.glob('screenshot-*.png'), key=lambda p: int(p.stem.split('-')[1]))
if not files:
    sys.exit('No screenshots in ' + str(OUT))

total_before = total_after = 0
for f in files:
    before = f.stat().st_size
    im = Image.open(f)
    im.load()
    if im.mode == 'RGBA' and im.getextrema()[3] == (255, 255):
        im = im.convert('RGB')  # screenshots are opaque; drop the unused alpha channel
    tmp = f.with_suffix('.tmp.png')
    im.save(tmp, 'PNG', optimize=True, compress_level=9)
    if tmp.stat().st_size < before:
        tmp.replace(f)
    else:
        tmp.unlink()
    after = f.stat().st_size
    total_before += before
    total_after += after
    print(f'{f.name}: {im.size[0]}x{im.size[1]}  {before // 1024} KB -> {after // 1024} KB')
print(f'Total: {total_before // 1024} KB -> {total_after // 1024} KB')

if '--install' in sys.argv:
    for old in ASSETS.glob('screenshot-*.*'):
        old.unlink()
    for f in files:
        shutil.copy2(f, ASSETS / f.name)
    print(f'Copied {len(files)} screenshots to {ASSETS}')
