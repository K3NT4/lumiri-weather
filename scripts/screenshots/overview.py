"""Build a labeled overview from the 13 captured PNGs (requires Pillow)."""

from pathlib import Path

from PIL import Image, ImageDraw, ImageFont

OUT = Path(__file__).resolve().parent / "output"
LABELS = {
    1: "Forecast · Lumiri preset",
    2: "Interactive map",
    3: "Sidebar and layouts",
    4: "Threshold alert",
    5: "Provider comparison",
    6: "Mobile forecast",
    7: "WordPress block editor",
    8: "Shortcode builder",
    9: "Getting started and settings",
    10: "Provider settings",
    11: "Alert thresholds",
    12: "Performance and diagnostics",
    13: "Dark theme · Lumiri preset",
}
COLUMNS = [(1, 3, 7), (2, 4, 8), (13, 5, 9, 10), (6, 11, 12)]
WIDTH, MARGIN, GAP = 1800, 40, 20
TOP = 118
TILE = (WIDTH - 2 * MARGIN - (len(COLUMNS) - 1) * GAP) // len(COLUMNS)

with_images = []
for numbers in COLUMNS:
    column = []
    for number in numbers:
        with Image.open(OUT / f"screenshot-{number}.png") as shot:
            shot.thumbnail((TILE - 24, 570 if number == 6 else 480), Image.Resampling.LANCZOS)
            column.append((number, shot.convert("RGB")))
    with_images.append(column)

height = max(sum(shot.height + 50 + GAP for _, shot in column) for column in with_images)
sheet = Image.new("RGB", (WIDTH, TOP + height + MARGIN - GAP), "#07162b")
draw = ImageDraw.Draw(sheet)
draw.text((MARGIN, 24), "Lumiri Weather", fill="#f3f9ff", font=ImageFont.load_default(size=37))
draw.text((MARGIN, 72), "LocalWP screenshot overview", fill="#66e4f2", font=ImageFont.load_default(size=20))

for index, column in enumerate(with_images):
    x = MARGIN + index * (TILE + GAP)
    y = TOP
    for number, shot in column:
        tile_height = shot.height + 50
        draw.rounded_rectangle((x, y, x + TILE, y + tile_height), 12,
                               fill="#10243a", outline="#28465c")
        draw.text((x + 14, y + 12), f"{number:02d}", fill="#ffcd53",
                  font=ImageFont.load_default(size=16))
        draw.text((x + 46, y + 10), LABELS[number], fill="#f3f9ff",
                  font=ImageFont.load_default(size=19))
        sheet.paste(shot, (x + (TILE - shot.width) // 2, y + 38))
        y += tile_height + GAP

sheet.save(OUT / "overview.png", optimize=True)
print(OUT / "overview.png")
