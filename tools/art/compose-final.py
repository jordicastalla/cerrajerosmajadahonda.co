"""
Prepara las ilustraciones DEFINITIVAS (entrega del cliente, generadas con Magnific)
y las publica en assets/img/ con los nombres exactos que usa el tema.

  python3 tools/art/compose-final.py CARPETA_CON_LOS_PNG

Los ficheros se reconocen por el identificador final de su nombre (p. ej. «…_O65sSYZynm.png»).
Para cada hueco del tema:
  1. detecta la figura sobre el fondo crema,
  2. recorta el aire sobrante arriba/abajo y ajusta a la proporción del hueco
     (si falta ancho, prolonga el fondo crema con su misma textura; si sobra, recorta centrado en la figura),
  3. genera nombre.webp (≤1200 px, calidad 85) + -800/-640/-480 con tools/optimize-images.py.
Además compone la viñeta panorámica (tríptico) y la imagen social og-cerrajeros-majadahonda.jpg.
Las PNG intermedias quedan en tools/art/final/ (no se versionan).
"""
import importlib.util
import sys
import tempfile
from pathlib import Path

import numpy as np
from fontTools.ttLib import TTFont
from PIL import Image, ImageChops, ImageDraw, ImageFilter, ImageFont

HERE = Path(__file__).resolve().parent
ROOT = HERE.parent.parent
OUT = HERE / "final"

_spec = importlib.util.spec_from_file_location("optimize_images", ROOT / "tools" / "optimize-images.py")
optimize_images = importlib.util.module_from_spec(_spec)
_spec.loader.exec_module(optimize_images)

# hueco del tema → (identificador del fichero entregado, proporción ancho/alto)
SLOTS = {
    "hero-cordero-cerrajero": ("O65sSYZynm", 1 / 1),     # llave maestra al hombro + bombín
    "servicio-apertura": ("vQ0BJXca47", 4 / 3),          # abriendo con ganzúas una puerta de madera
    "servicio-cambio": ("1lmF0nir4r", 4 / 3),            # bombín de latón y juego de llaves
    "servicio-cerrojo": ("vQ0B6wHa47", 4 / 3),           # atornillando un cerrojo en la puerta
    "servicio-cierres": ("N2x7uG26D9", 4 / 3),           # candado en persiana metálica enrollable
    "quienes-somos-taller": ("JNbsVh0Oq4", 1 / 1),       # banco de trabajo con bombín y llaves
    "contacto-cordero-maletin": ("s7CKnutl8e", 1 / 1),   # caminando con caja de herramientas
    "urgencia-cordero-puerta": ("lJEk2ipgv9", 6 / 5),    # puerta abierta, llavero en mano
    # Ilustraciones extra (fuera de las 9 de la guía): las escenas al teléfono.
    "quienes-somos-telefono": ("eIR0qV7dqL", 1 / 1),     # en su mesa con el teléfono rojo de disco
    "contacto-cordero-telefono": ("8azpgEdIrU", 1 / 1),  # primer plano al teléfono con un bombín
    "error-404-cordero-movil": ("mEWdm6MhJQ", 1 / 1),    # móvil a la oreja y llave dorada
}
TRIPTYCH = ("3zsyx3rREY", "3zsyOzbREY", "KLIuFNckqp")  # plaza con soportales · estación y pinos · zona comercial
OG_MASCOT = "Xm2VokEBfo"                                 # al teléfono con la llave

PINE, BRASS, TERRA, PARCH, INK, WHITE, BRASSL = "#143D2B", "#E5A93C", "#D94E34", "#FAF7F2", "#18261E", "#FFFFFF", "#F2D9A6"


def find(folder: Path, ident: str) -> Image.Image:
    hits = sorted(folder.glob(f"*{ident}*.png"))
    if not hits:
        sys.exit(f"No encuentro el fichero «…{ident}.png» en {folder}")
    return Image.open(hits[0]).convert("RGB")


def bg_color(im: Image.Image):
    return im.crop((0, 0, 40, 40)).resize((1, 1), Image.BOX).getpixel((0, 0))


def content_bbox(im: Image.Image):
    diff = ImageChops.difference(im, Image.new("RGB", im.size, bg_color(im))).convert("L")
    mask = diff.point(lambda v: 255 if v > 28 else 0).filter(ImageFilter.MinFilter(5))
    return mask.getbbox() or (0, 0, im.width, im.height)


def extend(im: Image.Image, left: int, right: int) -> Image.Image:
    """Prolonga el fondo lateralmente: color por fila tomado del borde + grano similar + fundido de 40 px."""
    a = np.asarray(im).astype(np.float32)
    h, w, _ = a.shape
    rng = np.random.default_rng(7)
    out = np.zeros((h, w + left + right, 3), np.float32)
    out[:, left:left + w] = a
    for side, n in (("l", left), ("r", right)):
        if n <= 0:
            continue
        strip = a[:, :24] if side == "l" else a[:, -24:]
        rows = strip.mean(axis=1)
        k = 41
        pad = np.pad(rows, ((k // 2, k // 2), (0, 0)), mode="edge")
        rows = np.stack([np.convolve(pad[:, c], np.ones(k) / k, mode="valid") for c in range(3)], axis=1)
        noise = rng.normal(0, float(strip.std(axis=(0, 1)).mean()), (h, n + 40, 1))
        fill = rows[:, None, :] + noise
        if side == "l":
            out[:, :n] = fill[:, :n]
            ramp = np.linspace(1, 0, 40)[None, :, None]
            out[:, n:n + 40] = fill[:, n:] * ramp + a[:, :40] * (1 - ramp)
        else:
            out[:, left + w:] = fill[:, 40:]
            ramp = np.linspace(0, 1, 40)[None, :, None]
            out[:, left + w - 40:left + w] = a[:, -40:] * (1 - ramp) + fill[:, :40] * ramp
    return Image.fromarray(np.clip(out, 0, 255).astype(np.uint8))


def fit(im: Image.Image, ratio: float, margin: int = 38) -> Image.Image:
    x0, y0, x1, y1 = content_bbox(im)
    top, bottom = max(0, y0 - margin), min(im.height, y1 + margin)
    im = im.crop((0, top, im.width, bottom))
    h = im.height
    want = round(h * ratio)
    cx = (x0 + x1) / 2
    if want <= im.width:
        left = int(min(max(cx - want / 2, 0), im.width - want))
        return im.crop((left, 0, left + want, h))
    extra = want - im.width
    left = int(min(max(round(want / 2 - cx), 0), extra))
    if x0 <= 3:   # la figura toca el borde izquierdo: no se puede prolongar por ahí
        left = 0
    if x1 >= im.width - 3:
        left = extra
    return extend(im, left, extra - left)


def triptych(folder: Path) -> Image.Image:
    gutter, line = 12, 3
    panel = (1200 - 2 * gutter) // 3
    canvas = Image.new("RGB", (1200, panel), PARCH)
    d = ImageDraw.Draw(canvas)
    for i, ident in enumerate(TRIPTYCH):
        p = find(folder, ident).resize((panel, panel), Image.LANCZOS)
        x = i * (panel + gutter)
        canvas.paste(p, (x, 0))
        if i:
            d.rectangle((x - gutter, 0, x - 1, panel), fill=PARCH)
            d.line((x - gutter, 0, x - gutter, panel), fill=INK, width=line)
            d.line((x - 1, 0, x - 1, panel), fill=INK, width=line)
    return canvas


def ttf(woff2: str, tmp: Path) -> str:
    f = TTFont(ROOT / "assets" / "fonts" / woff2)
    f.flavor = None
    dst = tmp / (Path(woff2).stem + ".ttf")
    f.save(dst)
    return str(dst)


def og(folder: Path) -> Image.Image:
    with tempfile.TemporaryDirectory() as t:
        tmp = Path(t)
        fr, at = ttf("fraunces-600-700.woff2", tmp), ttf("atkinson-hyperlegible-400.woff2", tmp)

        def fraunces(size, weight):
            f = ImageFont.truetype(fr, size)
            f.set_variation_by_axes([weight])
            return f

        im = Image.new("RGB", (1200, 630), PINE)
        d = ImageDraw.Draw(im)
        d.rectangle((0, 0, 1200, 64), fill=BRASS)
        d.line((0, 64, 1200, 64), fill=INK, width=4)
        d.ellipse((51, 23, 69, 41), fill="#1C7F45", outline=INK, width=3)
        d.text((84, 32), "Cerrajeros en Majadahonda · Urgencias 24 horas", font=fraunces(28, 600), fill=INK, anchor="lm")
        d.text((80, 230), "Cerrajeros", font=fraunces(86, 700), fill=WHITE, anchor="ls")
        d.text((80, 330), "Majadahonda", font=fraunces(86, 700), fill=BRASS, anchor="ls")
        d.text((82, 392), "Aperturas sin daños · Cerraduras · Cerrojos · Cierres", font=ImageFont.truetype(at, 28), fill=WHITE, anchor="ls")
        d.rounded_rectangle((80, 440, 550, 536), radius=48, fill=TERRA, outline=INK, width=5)
        d.text((315, 489), "912 908 972", font=fraunces(54, 700), fill=WHITE, anchor="mm")
        # Tarjeta con la mascota (recorte del original), filete de tinta y sombra dura latón.
        src = find(folder, OG_MASCOT)
        x0, y0, x1, y1 = content_bbox(src)
        card_w, card_h = 380, 470
        top, bottom = max(0, y0 - 30), min(src.height, y1 + 30)
        w = round((bottom - top) * card_w / card_h)
        cx = (x0 + x1) // 2
        left = min(max(cx - w // 2, 0), src.width - w)
        mascot = src.crop((left, top, left + w, bottom)).resize((card_w, card_h), Image.LANCZOS)
        cx0, cy0 = 760, 112
        d.rounded_rectangle((cx0 + 12, cy0 + 12, cx0 + card_w + 12, cy0 + card_h + 12), radius=30, fill=BRASS)
        mask = Image.new("L", (card_w, card_h), 0)
        ImageDraw.Draw(mask).rounded_rectangle((0, 0, card_w - 1, card_h - 1), radius=30, fill=255)
        im.paste(mascot, (cx0, cy0), mask)
        d.rounded_rectangle((cx0, cy0, cx0 + card_w, cy0 + card_h), radius=30, outline=INK, width=5)
        return im


def main():
    if len(sys.argv) != 2:
        sys.exit(__doc__)
    folder = Path(sys.argv[1]).expanduser()
    OUT.mkdir(parents=True, exist_ok=True)
    for name, (ident, ratio) in SLOTS.items():
        png = OUT / f"{name}.png"
        fit(find(folder, ident), ratio).save(png)
        optimize_images.webp_set(png, name)
    png = OUT / "mapa-zonas-majadahonda.png"
    triptych(folder).save(png)
    optimize_images.webp_set(png, "mapa-zonas-majadahonda")
    o = og(folder)
    o.save(OUT / "og-cerrajeros-majadahonda.png")
    o.save(ROOT / "assets" / "img" / "og-cerrajeros-majadahonda.jpg", "JPEG", quality=84, optimize=True, progressive=True)
    print("og-cerrajeros-majadahonda.jpg 1200×630")


if __name__ == "__main__":
    main()
