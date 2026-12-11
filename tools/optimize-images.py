"""
Optimiza ilustraciones para el tema.

  python3 tools/optimize-images.py --brand
      Logo del Schema (512 px) y apple-touch-icon desde tools/art/png/ (tras generate.py + render-art.cjs).

  python3 tools/optimize-images.py --placeholders
      Vuelve a poner las ilustraciones PROVISIONALES generadas (¡sobrescribe las definitivas!).

  python3 tools/optimize-images.py RUTA/imagen.(png|jpg|webp) nombre-exacto
      Para las ilustraciones DEFINITIVAS: p. ej.
      python3 tools/optimize-images.py ~/Descargas/IMG_123.png hero-cordero-cerrajero

Salida por ilustración: nombre.webp (≤1200 px de ancho, calidad 85) + nombre-800.webp
+ nombre-640.webp + nombre-480.webp. El tema lee el ancho/alto reales del fichero, así que width/height
y srcset se actualizan solos aunque cambie la proporción.
"""
import sys
from pathlib import Path
from PIL import Image

ROOT = Path(__file__).resolve().parent.parent
IMG = ROOT / "assets" / "img"
PNG = Path(__file__).resolve().parent / "art" / "png"
SPEC_NAMES = {
    "hero-cordero-cerrajero", "urgencia-cordero-puerta", "quienes-somos-taller", "contacto-cordero-maletin",
    "servicio-apertura", "servicio-cambio", "servicio-cerrojo", "servicio-cierres", "mapa-zonas-majadahonda",
}
# Escenas al teléfono añadidas después (Quiénes Somos, Contacto y 404); no tienen versión provisional.
NAMES = SPEC_NAMES | {"quienes-somos-telefono", "contacto-cordero-telefono", "error-404-cordero-movil"}


def webp_set(src: Path, name: str):
    im = Image.open(src).convert("RGB")
    if im.width > 1200:
        im = im.resize((1200, round(im.height * 1200 / im.width)), Image.LANCZOS)
    out = []
    for stale in ("-800", "-640", "-480"):  # variantes de una versión anterior más ancha
        (IMG / f"{name}{stale}.webp").unlink(missing_ok=True)
    for w, suffix in ((im.width, ""), (800, "-800"), (640, "-640"), (480, "-480")):
        if suffix and w >= im.width:
            continue
        v = im if w == im.width else im.resize((w, round(im.height * w / im.width)), Image.LANCZOS)
        dst = IMG / f"{name}{suffix}.webp"
        v.save(dst, "WEBP", quality=85, method=6)
        out.append(f"{dst.name} {v.width}×{v.height} {dst.stat().st_size // 1024} KB")
    print(" · ".join(out))


def main():
    IMG.mkdir(parents=True, exist_ok=True)
    if len(sys.argv) == 3:
        name = sys.argv[2]
        if name not in NAMES:
            sys.exit(f"Nombre no válido. Usa uno de: {', '.join(sorted(NAMES))}")
        webp_set(Path(sys.argv[1]), name)
        return
    if sys.argv[1:] == ["--placeholders"]:
        for name in sorted(SPEC_NAMES):
            webp_set(PNG / f"{name}.png", name)
        og = Image.open(PNG / "og-cerrajeros-majadahonda.png").convert("RGB")
        og.save(IMG / "og-cerrajeros-majadahonda.jpg", "JPEG", quality=84, optimize=True, progressive=True)
        print("og-cerrajeros-majadahonda.jpg (provisional)")
    elif sys.argv[1:] == ["--brand"]:
        Image.open(PNG / "logo-cerrajeros-majadahonda.png").save(IMG / "logo-cerrajeros-majadahonda.png", optimize=True)
        Image.open(PNG / "apple-touch-icon.png").convert("RGB").save(IMG / "apple-touch-icon.png", optimize=True)
        print("logo-cerrajeros-majadahonda.png · apple-touch-icon.png")
    else:
        sys.exit(__doc__)


if __name__ == "__main__":
    main()
