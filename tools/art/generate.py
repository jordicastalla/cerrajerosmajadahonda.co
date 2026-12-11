"""
Generador de las ilustraciones PROVISIONALES del tema (SVG → tools/art/svg/).

Estilo: ilustración editorial con trazo de tinta orgánica (#18261E), rellenos
planos con textura de trama y la paleta de marca. Protagonista: el cordero
maestro cerrajero (chaleco verde pino, cinturón de herramientas, llave de latón).

Son sustitutos dignos hasta que lleguen las ilustraciones definitivas: se
reemplazan con tools/optimize-images.py manteniendo el mismo nombre de fichero.

Uso: python3 tools/art/generate.py && node tools/render-art.mjs
"""
from math import cos, sin, pi, hypot
from pathlib import Path

OUT = Path(__file__).parent / "svg"
OUT.mkdir(exist_ok=True)

INK, PINE, BRASS, TERRA = "#18261E", "#143D2B", "#E5A93C", "#D94E34"
PARCH, WHITE, CREAM = "#FAF7F2", "#FFFFFF", "#F4ECDF"
FACE, PINK, STEEL, STEELD = "#F3E3CB", "#EBA58F", "#C3CCC7", "#8E9A94"
WOOD, WOODD, PINEL, BRASSL, PINEM = "#C98B55", "#94603A", "#2F6B4D", "#F3DDAE", "#1F5039"
SW = 6  # grosor del trazo de tinta


def svg(w, h, body, bg=PARCH):
    defs = f"""<defs>
<pattern id="hatch" width="14" height="14" patternUnits="userSpaceOnUse" patternTransform="rotate(35)"><line x1="0" y1="0" x2="0" y2="14" stroke="{INK}" stroke-width="2" opacity=".07"/></pattern>
<pattern id="dots" width="22" height="22" patternUnits="userSpaceOnUse"><circle cx="4" cy="4" r="2.2" fill="{INK}" opacity=".08"/></pattern>
</defs>"""
    return (f'<svg xmlns="http://www.w3.org/2000/svg" width="{w}" height="{h}" viewBox="0 0 {w} {h}">'
            f'{defs}<rect width="{w}" height="{h}" fill="{bg}"/>{body}</svg>')


def ink(extra=""):
    return f'stroke="{INK}" stroke-width="{SW}" stroke-linejoin="round" stroke-linecap="round" {extra}'


def cloud(cx, cy, rx, ry, n, bump=0.62, start=0.0):
    """Contorno de lana: arcos convexos sobre una elipse."""
    pts = [(cx + rx * cos(2 * pi * i / n + start), cy + ry * sin(2 * pi * i / n + start)) for i in range(n)]
    d = f"M{pts[0][0]:.1f} {pts[0][1]:.1f}"
    for i in range(n):
        x0, y0 = pts[i]
        x1, y1 = pts[(i + 1) % n]
        r = hypot(x1 - x0, y1 - y0) * bump
        d += f" A{r:.1f} {r:.1f} 0 0 1 {x1:.1f} {y1:.1f}"
    return d + "Z"


def sparkle(x, y, s=1.0, fill=BRASS):
    return (f'<path transform="translate({x} {y}) scale({s})" d="M0-26C3-8 8-3 26 0 8 3 3 8 0 26-3 8-8 3-26 0-8-3-3-8 0-26Z" '
            f'fill="{fill}" {ink("stroke-width=\"4\"")}/>')


def key(x, y, rot=0, s=1.0, hole=CREAM):
    """Llave maestra de latón (vertical, aro arriba en el origen)."""
    return f'''<g transform="translate({x} {y}) rotate({rot}) scale({s})">
<path d="M-9 56h18v176h40v18h-14v14h14v22h-58Z" fill="{BRASS}" {ink()}/>
<path d="M-2 70v150" stroke="{WHITE}" stroke-width="5" opacity=".55" stroke-linecap="round"/>
<rect x="-16" y="40" width="32" height="20" rx="4" fill="{BRASS}" {ink()}/>
<circle r="48" fill="{BRASS}" {ink()}/>
<circle r="48" fill="url(#hatch)"/>
<path d="M0-26a10 10 0 0 1 10 10 10 10 0 0 1 16 10 10 10 0 0 1-10 10 10 10 0 0 1-16 10 10 10 0 0 1-10-10 10 10 0 0 1-16-10 10 10 0 0 1 10-10 10 10 0 0 1 16-10Z" fill="{hole}" {ink("stroke-width=\"5\"")}/>
</g>'''


def tree(x, y, h, fill=PINE, trunk=True):
    w = h * 0.55
    t = f'<rect x="{x - 6}" y="{y - 14}" width="12" height="22" fill="{WOODD}" {ink("stroke-width=\"4\"")}/>' if trunk else ""
    return t + (f'<path d="M{x} {y - h}L{x + w * .5} {y - h * .45}H{x + w * .28}L{x + w * .62} {y - 8}H{x - w * .62}L{x - w * .28} {y - h * .45}H{x - w * .5}Z" '
                f'fill="{fill}" {ink("stroke-width=\"5\"")}/>')


def lamb(pose="key"):
    """Cordero maestro cerrajero en coordenadas locales 400×560 (centro x=200)."""
    parts = []
    # --- patas ---
    if pose == "walk":
        parts.append(f'<rect x="146" y="430" width="34" height="96" rx="15" fill="{INK}" transform="rotate(14 163 440)"/>')
        parts.append(f'<rect x="218" y="430" width="34" height="96" rx="15" fill="{INK}" transform="rotate(-16 235 440)"/>')
    elif pose != "bench":
        parts.append(f'<rect x="150" y="430" width="34" height="98" rx="15" fill="{INK}"/>')
        parts.append(f'<rect x="216" y="430" width="34" height="98" rx="15" fill="{INK}"/>')
    # --- brazo izquierdo (del espectador) detrás del cuerpo ---
    if pose in ("key", "picks", "walk"):
        parts.append(f'<path d="{cloud(102, 372, 30, 46, 8)}" fill="{WHITE}" {ink()}/>')
        parts.append(f'<circle cx="98" cy="420" r="17" fill="{INK}"/>')
    # --- cuerpo de lana ---
    parts.append(f'<path d="{cloud(200, 382, 116, 100, 15)}" fill="{WHITE}" {ink()}/>')
    parts.append(f'<path d="{cloud(200, 382, 116, 100, 15)}" fill="url(#dots)"/>')
    # --- chaleco verde pino ---
    left = "M114 318C106 370 110 424 126 462L194 472V420C182 382 170 344 150 306Z"
    right = "M286 318C294 370 290 424 274 462L206 472V420C218 382 230 344 250 306Z"
    parts.append(f'<path d="{left}" fill="{PINE}" {ink()}/><path d="{right}" fill="{PINE}" {ink()}/>')
    parts.append(f'<path d="M132 340C128 380 132 420 140 446" stroke="{PINEL}" stroke-width="5" fill="none" stroke-linecap="round"/>')
    parts.append(f'<circle cx="184" cy="398" r="7" fill="{BRASS}" {ink("stroke-width=\"3\"")}/><circle cx="186" cy="432" r="7" fill="{BRASS}" {ink("stroke-width=\"3\"")}/>')
    parts.append(f'<path d="M228 372h30v26h-30z" fill="{PINEM}" {ink("stroke-width=\"4\"")}/>')  # bolsillo
    # --- cinturón de herramientas ---
    parts.append(f'<path d="M116 452Q200 480 284 452L286 478Q200 506 114 478Z" fill="{INK}"/>')
    parts.append(f'<rect x="184" y="460" width="32" height="28" rx="5" fill="{BRASS}" {ink("stroke-width=\"4\"")}/><rect x="194" y="468" width="12" height="12" rx="2" fill="{INK}"/>')
    if pose != "bench":
        parts.append(f'<rect x="132" y="470" width="20" height="42" rx="8" fill="{TERRA}" {ink("stroke-width=\"4\"")}/><rect x="139" y="510" width="6" height="34" fill="{STEEL}" {ink("stroke-width=\"3\"")}/>')
        parts.append(f'<path d="M258 474l12 2-4 50a12 12 0 1 1-12 0Z" fill="{STEEL}" {ink("stroke-width=\"4\"")}/>')
    # --- orejas ---
    parts.append(f'<path d="M140 190C104 168 70 174 56 194 78 216 112 218 140 206Z" fill="{FACE}" {ink()}/><path d="M128 194C108 186 88 188 76 196 92 206 112 208 128 202Z" fill="{PINK}"/>')
    parts.append(f'<path d="M260 190C296 168 330 174 344 194 322 216 288 218 260 206Z" fill="{FACE}" {ink()}/><path d="M272 194C292 186 312 188 324 196 308 206 288 208 272 202Z" fill="{PINK}"/>')
    # --- cara ---
    parts.append(f'<path d="M200 122C252 122 272 162 270 208 268 258 240 296 200 296S132 258 130 208C128 162 148 122 200 122Z" fill="{FACE}" {ink()}/>')
    parts.append(f'<path d="{cloud(200, 140, 64, 34, 9, 0.66, 0.35)}" fill="{WHITE}" {ink()}/>')
    parts.append(f'<ellipse cx="172" cy="214" rx="8.5" ry="11" fill="{INK}"/><ellipse cx="228" cy="214" rx="8.5" ry="11" fill="{INK}"/>')
    parts.append(f'<circle cx="175" cy="209" r="3" fill="{WHITE}"/><circle cx="231" cy="209" r="3" fill="{WHITE}"/>')
    parts.append(f'<path d="M160 192q12-8 24-2M216 190q12-6 24 2" fill="none" {ink("stroke-width=\"4\"")}/>')
    parts.append(f'<circle cx="156" cy="246" r="13" fill="{TERRA}" opacity=".28"/><circle cx="244" cy="246" r="13" fill="{TERRA}" opacity=".28"/>')
    parts.append(f'<path d="M189 242Q200 237 211 242 207 254 200 256 193 254 189 242Z" fill="{INK}"/>')
    parts.append(f'<path d="M200 256v7M186 263q14 12 28 0" fill="none" {ink("stroke-width=\"4\"")}/>')
    # --- brazo derecho según la pose ---
    if pose == "key":
        parts.append(f'<path d="{cloud(306, 274, 28, 62, 9, 0.62, 0.5)}" fill="{WHITE}" {ink()} transform="rotate(29 306 274)"/>')
    elif pose == "bench":
        parts.append(f'<path d="{cloud(100, 412, 28, 60, 9)}" fill="{WHITE}" {ink()} transform="rotate(10 100 412)"/>')
        parts.append(f'<path d="{cloud(300, 412, 28, 60, 9)}" fill="{WHITE}" {ink()} transform="rotate(-10 300 412)"/>')
    elif pose == "picks":
        parts.append(f'<path d="{cloud(296, 330, 30, 48, 8, 0.62, 0.5)}" fill="{WHITE}" {ink()} transform="rotate(-25 296 330)"/>')
        parts.append(f'<circle cx="316" cy="290" r="18" fill="{INK}"/>')
    elif pose == "walk":
        parts.append(f'<path d="{cloud(298, 372, 30, 46, 8)}" fill="{WHITE}" {ink()}/>')
        parts.append(f'<circle cx="302" cy="420" r="17" fill="{INK}"/>')
    return "".join(parts)


def place(content, x, y, s):
    return f'<g transform="translate({x} {y}) scale({s})">{content}</g>'


def ground(cx, cy, rx, ry=30):
    return f'<ellipse cx="{cx}" cy="{cy}" rx="{rx}" ry="{ry}" fill="{INK}" opacity=".1"/>'


# ---------------------------------------------------------------- escenas
def hero():
    b = [f'<circle cx="600" cy="560" r="450" fill="{BRASSL}" {ink()}/>', '<circle cx="600" cy="560" r="450" fill="url(#hatch)"/>']
    for x, h in [(170, 300), (260, 380), (360, 250), (860, 270), (960, 390), (1050, 300)]:
        b.append(tree(x, 1010, h, PINE if h > 280 else PINEL))
    b.append(f'<path d="M40 1010Q600 960 1160 1010V1200H40Z" fill="{PINE}" {ink()}/>')
    b.append(f'<path d="M40 1010Q600 960 1160 1010" fill="none" stroke="{PINEL}" stroke-width="10" transform="translate(0 22)"/>')
    b.append(ground(600, 1046, 250, 30))
    b.append(place(lamb("key"), 250, 120, 1.75))
    hx, hy = 250 + 340 * 1.75, 120 + 214 * 1.75  # mano levantada
    b.append(key(hx + 29, hy - 118, 15, 1.1))
    b.append(f'<circle cx="{hx}" cy="{hy}" r="31" fill="{INK}"/>')
    b += [sparkle(990, 210, 1.2), sparkle(700, 170, .8), sparkle(1010, 470, .7, WHITE), sparkle(220, 300, .9, WHITE)]
    return svg(1200, 1200, "".join(b))


def door_scene():
    b = [f'<rect x="0" y="880" width="1200" height="120" fill="{CREAM}" {ink()}/>', f'<rect x="0" y="880" width="1200" height="120" fill="url(#hatch)"/>']
    b.append(f'<circle cx="1040" cy="150" r="62" fill="{BRASS}" {ink()}/><circle cx="1070" cy="130" r="56" fill="{PARCH}"/>')
    b += [sparkle(930, 110, .6), sparkle(1120, 260, .5)]
    b.append(f'<rect x="120" y="110" width="440" height="780" fill="{WOODD}" {ink()}/>')
    b.append(f'<rect x="150" y="140" width="380" height="750" fill="{INK}"/>')
    b.append(f'<path d="M150 140H230L520 186V844L230 890H150Z" fill="{WOOD}" {ink()}/>')
    b.append(f'<path d="M262 220 470 250V470L262 450ZM262 520 470 540V780L262 810Z" fill="none" stroke="{WOODD}" stroke-width="8" stroke-linejoin="round"/>')
    b.append(f'<circle cx="480" cy="520" r="16" fill="{BRASS}" {ink("stroke-width=\"4\"")}/><rect x="466" y="552" width="20" height="40" rx="6" fill="{STEEL}" {ink("stroke-width=\"4\"")}/>')
    b.append(f'<path d="M150 890 520 844 640 880Z" fill="{BRASS}" opacity=".35"/>')
    b.append(ground(800, 900, 190, 26))
    b.append(place(lamb("picks"), 590, 330, 1.05))
    picks = ""
    for i, a in enumerate([-40, -20, 0, 20]):
        picks += (f'<g transform="translate(925 625) rotate({a})"><rect x="-5" y="-150" width="10" height="120" rx="4" fill="{STEEL}" {ink("stroke-width=\"4\"")}/>'
                  f'<path d="M0-150q-14-10-6-26" fill="none" {ink("stroke-width=\"5\"")}/><rect x="-11" y="-40" width="22" height="48" rx="8" fill="{TERRA if i % 2 else PINE}" {ink("stroke-width=\"4\"")}/></g>')
    b.append(picks)
    b.append(f'<circle cx="925" cy="630" r="20" fill="{INK}"/>')
    return svg(1200, 1000, "".join(b), PARCH)


def workshop():
    b = [f'<rect x="60" y="60" width="1080" height="520" rx="18" fill="{CREAM}" {ink()}/>', '<rect x="60" y="60" width="1080" height="520" rx="18" fill="url(#dots)"/>']
    for i, x in enumerate(range(130, 520, 70)):
        b.append(f'<circle cx="{x}" cy="120" r="7" fill="{INK}"/>')
        b.append(key(x, 160 + (i % 2) * 20, 0, .42 + (i % 3) * .05))
    for i, x in enumerate(range(820, 1090, 60)):
        b.append(f'<circle cx="{x}" cy="120" r="7" fill="{INK}"/><rect x="{x - 9}" y="128" width="18" height="60" rx="6" fill="{TERRA if i % 2 else PINE}" {ink("stroke-width=\"4\"")}/><path d="M{x - 6} 188h12l-2 200h-8Z" fill="{STEEL}" {ink("stroke-width=\"4\"")}/>')
    b.append(place(lamb("bench"), 395, 150, 1.0))
    b.append(f'<rect x="40" y="610" width="1120" height="60" rx="8" fill="{WOOD}" {ink()}/><path d="M60 632H1140" stroke="{WOODD}" stroke-width="6"/>')
    b.append(f'<rect x="100" y="670" width="40" height="230" fill="{WOODD}" {ink()}/><rect x="1060" y="670" width="40" height="230" fill="{WOODD}" {ink()}/>')
    b.append(f'<g transform="rotate(-4 700 160)"><path d="M600 90h200v150H600Z" fill="{WHITE}" {ink()}/><path d="M620 120h150M620 150h150M620 180h70" stroke="{PINE}" stroke-width="5" stroke-linecap="round"/><circle cx="745" cy="200" r="20" fill="none" stroke="{PINE}" stroke-width="4"/><circle cx="700" cy="96" r="8" fill="{TERRA}" {ink("stroke-width=\"3\"")}/></g>')
    for x in (230, 300):
        b.append(f'<g transform="translate({x} 560)"><path d="M-24 0a24 24 0 1 1 48 0l-8 46h-32Z" fill="{BRASS}" {ink()}/><circle cy="0" r="7" fill="{INK}"/><rect x="-3" y="6" width="6" height="22" fill="{INK}"/></g>')
    b.append(f'<path d="M488 600L380 530" stroke="{STEEL}" stroke-width="14" stroke-linecap="round"/><path d="M488 600L380 530" stroke="{INK}" stroke-width="3" stroke-dasharray="4 8"/><rect x="474" y="586" width="44" height="22" rx="8" fill="{TERRA}" {ink("stroke-width=\"4\"")} transform="rotate(33 496 597)"/>')
    b.append(f'<g transform="translate(712 572)"><path d="M-20 0a20 20 0 1 1 40 0l-7 38h-26Z" fill="{BRASS}" {ink("stroke-width=\"5\"")}/><circle r="6" fill="{INK}"/></g>')
    b.append(f'<circle cx="496" cy="604" r="19" fill="{INK}"/><circle cx="696" cy="604" r="19" fill="{INK}"/>')
    b.append(f'<rect x="900" y="540" width="150" height="70" rx="10" fill="{STEELD}" {ink()}/><rect x="940" y="500" width="70" height="44" rx="6" fill="{STEEL}" {ink()}/>')
    return svg(1200, 900, "".join(b), PARCH)


def walk_scene():
    b = [f'<path d="M0 860Q600 820 1200 860V1000H0Z" fill="{PINE}" {ink()}/>', f'<path d="M80 900H1120" stroke="{BRASS}" stroke-width="8" stroke-dasharray="40 30"/>']
    b.append(f'<circle cx="930" cy="290" r="190" fill="{WHITE}" {ink()}/><circle cx="930" cy="290" r="170" fill="none" stroke="{BRASS}" stroke-width="16"/>')
    for i in range(24):
        a = 2 * pi * i / 24
        r1, r2 = (140, 158) if i % 6 else (128, 158)
        b.append(f'<path d="M{930 + r1 * sin(a):.1f} {290 - r1 * cos(a):.1f}L{930 + r2 * sin(a):.1f} {290 - r2 * cos(a):.1f}" {ink("stroke-width=\"5\" fill=\"none\"")}/>')
    b.append(f'<path d="M930 290V180M930 290L1010 320" {ink("stroke-width=\"10\" fill=\"none\"")}/><circle cx="930" cy="290" r="12" fill="{TERRA}" {ink("stroke-width=\"4\"")}/>')
    b.append(f'<path d="M150 520h120M120 580h140M170 640h100" stroke="{INK}" stroke-width="7" stroke-linecap="round" opacity=".35"/>')
    b.append(ground(520, 870, 190, 24))
    b.append(place(lamb("walk"), 300, 300, 1.05))
    b.append(f'<path d="M600 760v-40a18 18 0 0 1 18-18h44a18 18 0 0 1 18 18v40" fill="none" {ink("stroke-width=\"8\"")}/>')
    b.append(f'<rect x="560" y="740" width="160" height="110" rx="14" fill="{PINE}" {ink()}/><path d="M560 782H720" stroke="{INK}" stroke-width="5"/><rect x="586" y="772" width="18" height="22" rx="4" fill="{BRASS}" {ink("stroke-width=\"3\"")}/><rect x="676" y="772" width="18" height="22" rx="4" fill="{BRASS}" {ink("stroke-width=\"3\"")}/>')
    b.append(f'<circle cx="618" cy="738" r="18" fill="{INK}"/>')
    b += [sparkle(1110, 560, .6), sparkle(740, 130, .7)]
    return svg(1200, 1000, "".join(b), PARCH)


def lock_section():
    b = ['<rect width="1200" height="900" fill="url(#dots)"/>']
    b.append(f'<rect x="250" y="210" width="760" height="460" rx="60" fill="{BRASS}" {ink()}/><rect x="250" y="210" width="760" height="460" rx="60" fill="url(#hatch)"/>')
    b.append(f'<rect x="290" y="440" width="700" height="190" rx="30" fill="{BRASSL}" {ink()}/>')
    b.append(f'<path d="M290 520H990" stroke="{INK}" stroke-width="5" stroke-dasharray="14 10"/>')
    for i, x in enumerate(range(400, 960, 110)):
        kp = 70 + (i * 37) % 60
        b.append(f'<rect x="{x - 22}" y="250" width="44" height="190" fill="{CREAM}" {ink("stroke-width=\"5\"")}/>')
        b.append(f'<path d="M{x - 14} 262' + "".join(f" l28 12 l-28 12" for _ in range(4)) + f'" fill="none" {ink("stroke-width=\"4\"")}/>')
        b.append(f'<rect x="{x - 18}" y="{360 - kp // 3}" width="36" height="{80 + kp // 3}" rx="6" fill="{BRASS}" {ink("stroke-width=\"5\"")}/>')
        b.append(f'<path d="M{x - 18} {440}h36v{kp}l-18 18-18-18Z" fill="{STEEL}" {ink("stroke-width=\"5\"")}/>')
    b.append(f'<path d="M60 590H760l40-30 30 30" fill="none" stroke="{STEELD}" stroke-width="20" stroke-linecap="round" stroke-linejoin="round"/><path d="M60 590H760l40-30 30 30" fill="none" {ink("stroke-width=\"4\"")}/>')
    b.append(f'<rect x="20" y="560" width="120" height="60" rx="18" fill="{TERRA}" {ink()}/>')
    b.append(f'<path d="M180 700V640H330" fill="none" stroke="{STEELD}" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/><path d="M180 700V640H330" fill="none" {ink("stroke-width=\"4\"")}/>')
    b.append(f'<rect x="150" y="700" width="60" height="110" rx="16" fill="{PINE}" {ink()}/>')
    b += [sparkle(1080, 150, 1.0), sparkle(160, 180, .7, WHITE)]
    return svg(1200, 900, "".join(b), CREAM)


def cylinder_scene():
    b = ['<rect width="1200" height="900" fill="url(#dots)"/>']
    b.append(f'<circle cx="520" cy="450" r="330" fill="{STEEL}" {ink()}/><circle cx="520" cy="450" r="290" fill="{STEELD}" {ink()}/><circle cx="520" cy="450" r="290" fill="url(#hatch)"/>')
    for a in range(0, 360, 90):
        b.append(f'<circle cx="{520 + 250 * cos(a * pi / 180 + .78):.0f}" cy="{450 + 250 * sin(a * pi / 180 + .78):.0f}" r="14" fill="{STEEL}" {ink("stroke-width=\"4\"")}/>')
    b.append(f'<path d="M520 220a120 120 0 0 1 90 200l40 240H390l40-240a120 120 0 0 1 90-200Z" fill="{BRASS}" {ink()}/>')
    b.append(f'<path d="M520 260a80 80 0 0 1 0 160 80 80 0 0 1 0-160Z" fill="{BRASSL}" {ink("stroke-width=\"5\"")}/>')
    b.append(f'<path d="M508 270h24l-6 60 10 20-10 20 6 60h-24l6-60-10-20 10-20Z" fill="{INK}"/>')
    b.append(f'<path d="M450 480h140M440 540h160M430 600h180" stroke="{WHITE}" stroke-width="6" opacity=".45" stroke-linecap="round"/>')
    b.append(key(1010, 250, 62, .85))
    b.append(key(1060, 560, 100, .75))
    b += [sparkle(300, 160, 1.0), sparkle(1100, 160, .7, WHITE), sparkle(860, 760, .6)]
    return svg(1200, 900, "".join(b), CREAM)


def bolt_scene():
    b = [f'<rect x="0" y="0" width="700" height="900" fill="{WOOD}" {ink()}/>', '<rect width="700" height="900" fill="url(#hatch)"/>']
    for y in range(80, 900, 160):
        b.append(f'<path d="M30 {y}q160 20 320 0t320 0" fill="none" stroke="{WOODD}" stroke-width="5" opacity=".6"/>')
    b.append(f'<rect x="700" y="0" width="150" height="900" fill="{WOODD}" {ink()}/><rect x="850" y="0" width="350" height="900" fill="{CREAM}" {ink()}/>')
    b.append(f'<rect x="250" y="300" width="420" height="230" rx="24" fill="{PINE}" {ink()}/><rect x="250" y="300" width="420" height="230" rx="24" fill="url(#hatch)"/>')
    b.append(f'<rect x="560" y="370" width="270" height="90" rx="10" fill="{STEEL}" {ink()}/><path d="M580 392H810" stroke="{WHITE}" stroke-width="8" opacity=".6" stroke-linecap="round"/>')
    b.append(f'<rect x="740" y="330" width="80" height="170" rx="10" fill="{STEELD}" {ink()}/><rect x="760" y="372" width="60" height="86" fill="{INK}"/>')
    b.append(f'<rect x="560" y="370" width="200" height="90" rx="10" fill="{STEEL}" {ink()}/>')
    b.append(f'<circle cx="390" cy="415" r="80" fill="{BRASS}" {ink()}/><circle cx="390" cy="415" r="46" fill="{BRASSL}" {ink("stroke-width=\"5\"")}/><rect x="378" y="370" width="24" height="90" rx="10" fill="{BRASS}" {ink("stroke-width=\"5\"")}/>')
    for x, y in [(280, 330), (640, 330), (280, 500), (640, 500)]:
        b.append(f'<circle cx="{x}" cy="{y}" r="11" fill="{STEEL}" {ink("stroke-width=\"4\"")}/>')
    b.append(f'<path d="M420 560q60 80 0 160q-60 80 0 140" fill="none" stroke="{STEELD}" stroke-width="16" stroke-dasharray="26 12" stroke-linecap="round"/>')
    b.append(f'<path d="M1000 280v380M1060 330v280" stroke="{PINE}" stroke-width="8" stroke-linecap="round" opacity=".25"/>')
    b += [sparkle(980, 160, 1.0), sparkle(140, 150, .8, WHITE), sparkle(1080, 760, .7)]
    return svg(1200, 900, "".join(b), CREAM)


def shutter_scene():
    b = [f'<rect x="0" y="800" width="1200" height="100" fill="{STEELD}" {ink()}/>', '<rect y="800" width="1200" height="100" fill="url(#hatch)"/>']
    b.append(f'<rect x="80" y="60" width="1040" height="760" fill="{CREAM}" {ink()}/>')
    stripes = "".join(f'<path d="M{120 + i * 80} 140h80l-10 70h-80Z" fill="{TERRA if i % 2 == 0 else WHITE}" {ink("stroke-width=\"5\"")}/>' for i in range(12))
    b.append(stripes[: len(stripes)])
    b.append(f'<rect x="120" y="100" width="960" height="44" rx="8" fill="{PINE}" {ink()}/>')
    b.append(f'<rect x="200" y="250" width="800" height="560" fill="{STEEL}" {ink()}/>')
    for y in range(270, 800, 34):
        b.append(f'<path d="M200 {y}H1000" stroke="{STEELD}" stroke-width="6"/>')
    b.append(f'<rect x="170" y="230" width="30" height="580" fill="{PINE}" {ink()}/><rect x="1000" y="230" width="30" height="580" fill="{PINE}" {ink()}/>')
    b.append(f'<rect x="170" y="210" width="860" height="40" rx="6" fill="{PINE}" {ink()}/>')
    b.append(f'<rect x="200" y="776" width="800" height="30" fill="{STEELD}" {ink()}/>')
    b.append(f'<rect x="540" y="800" width="120" height="26" rx="4" fill="{INK}"/>')
    b.append(f'<path d="M560 712v-40a40 40 0 0 1 80 0v40" fill="none" stroke="{STEELD}" stroke-width="20"/><path d="M560 712v-40a40 40 0 0 1 80 0v40" fill="none" {ink("stroke-width=\"4\"")}/>')
    b.append(f'<rect x="520" y="700" width="160" height="110" rx="18" fill="{BRASS}" {ink()}/><rect x="520" y="700" width="160" height="110" rx="18" fill="url(#hatch)"/><circle cx="600" cy="745" r="14" fill="{INK}"/><rect x="594" y="750" width="12" height="30" fill="{INK}"/>')
    b += [sparkle(1110, 180, .8), sparkle(110, 460, .7, WHITE)]
    return svg(1200, 900, "".join(b), PARCH)


def panorama():
    b = [f'<circle cx="980" cy="120" r="60" fill="{BRASSL}" {ink("stroke-width=\"5\"")}/>']
    b.append(f'<path d="M0 430H1200V500H0Z" fill="{PINE}" {ink()}/>')
    # Plaza Mayor: soportales y torre
    b.append(f'<rect x="40" y="210" width="360" height="220" fill="{CREAM}" {ink()}/><rect x="40" y="180" width="360" height="36" fill="{TERRA}" {ink()}/>')
    for x in range(60, 400, 70):
        b.append(f'<path d="M{x} 430V330a25 25 0 0 1 50 0V430Z" fill="{INK}" opacity=".85"/>')
    for x in range(70, 400, 70):
        b.append(f'<rect x="{x}" y="240" width="30" height="40" fill="{BRASSL}" {ink("stroke-width=\"4\"")}/>')
    b.append(f'<rect x="420" y="90" width="90" height="340" fill="{CREAM}" {ink()}/><path d="M410 92L465 30 520 92Z" fill="{TERRA}" {ink()}/><path d="M448 150a17 17 0 0 1 34 0v40h-34Z" fill="{INK}"/><circle cx="465" cy="250" r="20" fill="{WHITE}" {ink("stroke-width=\"4\"")}/>')
    # Monte del Pilar
    for x, h in [(560, 230), (620, 300), (690, 250), (750, 320), (810, 240)]:
        b.append(tree(x, 440, h, PINE if h > 260 else PINEL))
    # chalé
    b.append(f'<rect x="850" y="300" width="150" height="130" fill="{WHITE}" {ink()}/><path d="M835 305L925 230 1015 305Z" fill="{TERRA}" {ink()}/><rect x="905" y="360" width="40" height="70" fill="{WOOD}" {ink("stroke-width=\"4\"")}/><rect x="865" y="330" width="30" height="30" fill="{BRASSL}" {ink("stroke-width=\"4\"")}/>')
    # comercios de Gran Vía
    b.append(f'<rect x="1020" y="250" width="170" height="180" fill="{CREAM}" {ink()}/>')
    b.append("".join(f'<path d="M{1020 + i * 34} 290h34l-6 32h-34Z" fill="{PINE if i % 2 else BRASS}" {ink("stroke-width=\"4\"")}/>' for i in range(5)))
    b.append(f'<rect x="1040" y="340" width="60" height="90" fill="{STEEL}" {ink("stroke-width=\"4\"")}/><rect x="1115" y="340" width="55" height="60" fill="{BRASSL}" {ink("stroke-width=\"4\"")}/>')
    b += [sparkle(640, 90, .6), sparkle(300, 90, .5, WHITE)]
    return svg(1200, 500, "".join(b), PARCH)


def og():
    b = [f'<rect width="1200" height="630" fill="{PINE}"/>', '<rect width="1200" height="630" fill="url(#hatch)"/>']
    b.append(f'<rect x="0" y="0" width="1200" height="64" fill="{BRASS}"/><path d="M0 64H1200" stroke="{INK}" stroke-width="4"/>')
    b.append(f'<circle cx="60" cy="32" r="9" fill="#1C7F45" stroke="{INK}" stroke-width="3"/>')
    b.append(f'<text x="84" y="42" font-family="Fraunces" font-weight="600" font-size="28" fill="{INK}">Cerrajeros en Majadahonda · Urgencias 24 horas</text>')
    b.append(f'<text x="80" y="230" font-family="Fraunces" font-weight="700" font-size="86" fill="{WHITE}">Cerrajeros</text>')
    b.append(f'<text x="80" y="330" font-family="Fraunces" font-weight="700" font-size="86" fill="{BRASS}">Majadahonda</text>')
    b.append(f'<text x="82" y="392" font-family="Atkinson Hyperlegible" font-size="30" fill="{WHITE}">Aperturas sin daños · Cerraduras · Cerrojos · Cierres</text>')
    b.append(f'<rect x="80" y="440" width="470" height="96" rx="48" fill="{TERRA}" stroke="{INK}" stroke-width="5"/>')
    b.append(f'<text x="315" y="505" text-anchor="middle" font-family="Fraunces" font-weight="700" font-size="54" fill="{WHITE}">912 908 972</text>')
    b.append(f'<circle cx="960" cy="400" r="230" fill="{BRASSL}" {ink()}/>')
    b.append(place(lamb("key"), 790, 120, 0.9))
    hx, hy = 790 + 340 * .9, 120 + 214 * .9
    b.append(key(hx + 15, hy - 60, 15, .58))
    b.append(f'<circle cx="{hx}" cy="{hy}" r="16" fill="{INK}"/>')
    return svg(1200, 630, "".join(b), PINE)


def isotipo(size=48, bg=None):
    """Isotipo: cabeza del cordero negro con gafas de sol (mascota definitiva) sobre círculo latón."""
    body = ('<circle cx="24" cy="24" r="22.5" fill="#E5A93C" stroke="#18261E" stroke-width="1.5"/><g fill="#F3E3CB" stroke="#18261E" stroke-width="1.3" stroke-linejoin="round"><path d="M10.2 21.4c-3.2-.2-5.6-1.6-6.4-3.2 2.4-1.3 5.6-1.2 8 .4ZM37.8 21.4c3.2-.2 5.6-1.6 6.4-3.2-2.4-1.3-5.6-1.2-8 .4Z"/></g><g fill="#18261E"><circle cx="15.5" cy="14.5" r="4.6"/><circle cx="20.5" cy="10.8" r="4.9"/><circle cx="27.5" cy="10.8" r="4.9"/><circle cx="32.5" cy="14.5" r="4.6"/><circle cx="13.2" cy="20.5" r="4.2"/><circle cx="34.8" cy="20.5" r="4.2"/><circle cx="13.8" cy="26.8" r="4.3"/><circle cx="34.2" cy="26.8" r="4.3"/><circle cx="17" cy="32.2" r="4.4"/><circle cx="31" cy="32.2" r="4.4"/><circle cx="24" cy="34.6" r="4.8"/></g><path d="M24 14.4c5 0 8.2 2.8 8.2 7.4 0 2.4-.9 4.3-2.2 6-1.4 2.7-3.5 4.8-6 4.8s-4.6-2.1-6-4.8c-1.3-1.7-2.2-3.6-2.2-6 0-4.6 3.2-7.4 8.2-7.4Z" fill="#F3E3CB" stroke="#18261E" stroke-width="1.2"/><g fill="#18261E"><circle cx="20" cy="13.6" r="3.4"/><circle cx="24" cy="12.4" r="3.6"/><circle cx="28" cy="13.6" r="3.4"/></g><path d="M16.4 19.4h15.2M17 19.6c0 2.8.6 4.6 3.2 4.6s2.9-1.9 2.9-4.6ZM31 19.6c0 2.8-.6 4.6-3.2 4.6s-2.9-1.9-2.9-4.6Z" fill="#18261E" stroke="#18261E" stroke-width="1.3" stroke-linejoin="round"/><path d="M18.6 20.8l1.4 1.6M26.5 20.8l1.4 1.6" stroke="#FFFFFF" stroke-width=".9" stroke-linecap="round" opacity=".75"/><ellipse cx="24" cy="28.4" rx="1.7" ry="1.1" fill="#18261E"/><path d="M21.6 30.4q2.4 1.6 4.8 0" fill="none" stroke="#18261E" stroke-width="1" stroke-linecap="round"/>')
    if bg:
        body = f'<rect width="48" height="48" fill="{bg}"/><g transform="translate(4 4) scale(.8333)">{body}</g>'
    return f'<svg xmlns="http://www.w3.org/2000/svg" width="{size}" height="{size}" viewBox="0 0 48 48">{body}</svg>'


SCENES = {
    "hero-cordero-cerrajero": hero,
    "urgencia-cordero-puerta": door_scene,
    "quienes-somos-taller": workshop,
    "contacto-cordero-maletin": walk_scene,
    "servicio-apertura": lock_section,
    "servicio-cambio": cylinder_scene,
    "servicio-cerrojo": bolt_scene,
    "servicio-cierres": shutter_scene,
    "mapa-zonas-majadahonda": panorama,
    "og-cerrajeros-majadahonda": og,
}

if __name__ == "__main__":
    for name, fn in SCENES.items():
        (OUT / f"{name}.svg").write_text(fn(), encoding="utf-8")
    (OUT / "logo-cerrajeros-majadahonda.svg").write_text(isotipo(512), encoding="utf-8")
    (OUT / "apple-touch-icon.svg").write_text(isotipo(180, PINE), encoding="utf-8")
    print(f"{len(SCENES) + 2} SVG en {OUT}")
