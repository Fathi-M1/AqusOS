"""Generate transparent teardrop logo PNGs using Pillow."""
from pathlib import Path
from PIL import Image, ImageDraw
import math

BASE = Path(__file__).resolve().parent
SIZE = 160
H = 192


def teardrop_outline(cx: float, cy: float, scale: float) -> list:
    return [
        (cx, cy - scale * 0.88),
        (cx + scale * 0.15, cy - scale * 0.55),
        (cx + scale * 0.55, cy - scale * 0.1),
        (cx + scale * 0.62, cy + scale * 0.35),
        (cx + scale * 0.45, cy + scale * 0.68),
        (cx + scale * 0.2, cy + scale * 0.82),
        (cx, cy + scale * 0.88),
        (cx - scale * 0.2, cy + scale * 0.82),
        (cx - scale * 0.45, cy + scale * 0.68),
        (cx - scale * 0.62, cy + scale * 0.35),
        (cx - scale * 0.55, cy - scale * 0.1),
        (cx - scale * 0.15, cy - scale * 0.55),
    ]


def hex_to_rgb(h: str):
    h = h.lstrip("#")
    return tuple(int(h[i:i + 2], 16) for i in (0, 2, 4))


def draw_logo(stroke_hex: str, fill_water: bool, filename: str):
    img = Image.new("RGBA", (SIZE, H), (0, 0, 0, 0))
    draw = ImageDraw.Draw(img)
    cx, cy = SIZE // 2, H // 2 + 4
    scale = min(SIZE, H) * 0.42
    outline_pts = teardrop_outline(cx, cy, scale)
    stroke = hex_to_rgb(stroke_hex) + (255,)

    if fill_water:
        water_level = cy + scale * 0.05
        mask = Image.new("L", (SIZE, H), 0)
        mask_draw = ImageDraw.Draw(mask)
        mask_draw.polygon(outline_pts, fill=255)
        water_clipped = Image.new("RGBA", (SIZE, H), (0, 0, 0, 0))
        cistern = (29, 107, 120, 255)
        for y in range(H):
            for x in range(SIZE):
                if mask.getpixel((x, y)) > 0 and y >= water_level:
                    water_clipped.putpixel((x, y), cistern)
        img.alpha_composite(water_clipped)
        wave_y = int(water_level)
        for dx in range(-SIZE // 2, SIZE // 2):
            wx = cx + dx
            if 0 <= wx < SIZE:
                wy = wave_y + int(2 * math.sin(dx / 8))
                if 0 <= wy < H and mask.getpixel((wx, wy)) > 0:
                    draw.ellipse([wx - 1, wy - 1, wx + 1, wy + 1], fill=cistern)

    draw.polygon(outline_pts, outline=stroke, width=4)
    out = BASE / filename
    img.save(out, "PNG")
    print(f"Wrote {out}")


draw_logo("#1E2320", True, "logo-dark.png")
draw_logo("#EAE2CE", True, "logo-light.png")
draw_logo("#1E2320", False, "logo-dark-outline.png")
draw_logo("#EAE2CE", False, "logo-light-outline.png")

# Solid teardrop silhouette for splash water mask
mask_img = Image.new("RGBA", (SIZE, H), (0, 0, 0, 0))
mask_draw = ImageDraw.Draw(mask_img)
cx, cy = SIZE // 2, H // 2 + 4
scale = min(SIZE, H) * 0.42
mask_draw.polygon(teardrop_outline(cx, cy, scale), fill=(255, 255, 255, 255))
mask_img.save(BASE / "logo-teardrop-mask.png", "PNG")
print(f"Wrote {BASE / 'logo-teardrop-mask.png'}")

small = Image.open(BASE / "logo-dark.png").resize((32, 38), Image.Resampling.LANCZOS)
small.save(BASE / "favicon.png", "PNG")
print("Done")
