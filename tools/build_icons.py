#!/usr/bin/env python3
"""
Builds assets/css/icons.css and assets/vendor/phosphor/phosphor-duotone-subset.woff2.

The pages keep their Bootstrap Icons class names (bi bi-cart-plus ...). This file
redraws each one with the matching Phosphor *duotone* glyph (two layers: a soft
fill plus an outline), so no PHP or JS has to change. Any bi-* class missing from
MAP below simply keeps its Bootstrap glyph.

Run after adding a mapping:
  npm pack @phosphor-icons/web && tar xzf phosphor-icons-web-*.tgz
  python3 tools/build_icons.py package/src/duotone
"""
import os, re, sys, subprocess

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

# Bootstrap Icons name -> Phosphor name
MAP = {
    "alarm": "alarm", "arrow-up": "arrow-up", "arrow-down": "arrow-down",
    "arrow-clockwise": "arrow-clockwise", "arrow-counterclockwise": "arrow-counter-clockwise",
    "arrow-left": "arrow-left", "arrow-right": "arrow-right", "arrow-left-right": "arrows-left-right",
    "arrow-repeat": "arrows-clockwise", "arrow-return-left": "arrow-u-up-left", "arrow-up-circle": "arrow-circle-up",
    "arrows-collapse": "arrows-in-line-vertical", "arrows-fullscreen": "arrows-out", "fullscreen-exit": "arrows-in",
    "bag": "handbag", "bag-check": "bag-simple", "bank": "bank", "bar-chart": "chart-bar", "bar-chart-line": "chart-line-up",
    "bell": "bell", "book": "book-open", "box": "package", "box-seam": "package", "boxes": "stack",
    "box-arrow-in-down": "tray-arrow-down", "box-arrow-in-right": "sign-in", "box-arrow-right": "sign-out", "box-arrow-up": "tray-arrow-up",
    "braces": "brackets-curly", "briefcase": "briefcase", "briefcase-fill": "storefront", "building": "buildings",
    "calculator": "calculator", "calendar": "calendar-blank", "calendar-check": "calendar-check", "calendar-plus": "calendar-plus",
    "calendar-week": "calendar", "calendar-x": "calendar-x", "car-front": "car", "cart": "shopping-cart-simple",
    "cart-check": "shopping-cart", "cart-plus": "shopping-cart-simple", "cart-x": "shopping-cart",
    "cash": "money", "cash-coin": "coins", "cash-stack": "money-wavy", "chat-dots": "chat-circle-dots", "chat-left-text": "chat-text",
    "check": "check", "check-all": "checks", "check-circle": "check-circle", "check-circle-fill": "check-circle", "check-lg": "check",
    "check2": "check", "check2-circle": "check-circle", "chevron-down": "caret-down", "chevron-left": "caret-left", "chevron-right": "caret-right",
    "clock": "clock", "clock-history": "clock-counter-clockwise", "cloud-download": "cloud-arrow-down", "code-slash": "code",
    "controller": "game-controller", "cpu": "cpu", "credit-card": "credit-card", "cup-hot": "coffee", "currency-dollar": "currency-circle-dollar",
    "dash-circle": "minus-circle", "database-gear": "database", "database-x": "database", "download": "download-simple", "droplet": "drop",
    "envelope": "envelope-simple", "envelope-check": "envelope-simple-open", "envelope-fill": "envelope-simple",
    "exclamation-circle": "warning-circle", "exclamation-octagon-fill": "warning-octagon", "exclamation-triangle": "warning",
    "exclamation-triangle-fill": "warning", "eye": "eye", "eye-slash": "eye-slash", "file-earmark": "file", "file-earmark-text": "file-text",
    "file-text": "file-text", "filter": "funnel-simple", "folder": "folder", "folder-fill": "folder-open", "funnel": "funnel",
    "gear": "gear-six", "graph-down": "trend-down", "graph-up": "trend-up", "graph-up-arrow": "chart-line-up", "grid-3x3-gap": "squares-four",
    "hdd-rack": "hard-drives", "heart-pulse": "heartbeat", "hourglass-split": "hourglass-medium", "house": "house", "image": "image",
    "inbox": "tray", "info-circle": "info", "info-circle-fill": "info", "journal-text": "notebook", "key": "key",
    "layout-sidebar-inset": "sidebar-simple", "layout-text-sidebar": "sidebar", "lightbulb": "lightbulb", "lightning": "lightning",
    "lightning-charge": "lightning", "list": "list", "list-check": "list-checks", "list-ul": "list-bullets", "palette": "palette",
    "pause-circle": "pause-circle", "pencil": "pencil-simple", "people": "users-three", "person": "user", "person-badge": "identification-badge",
    "person-check": "user-check", "person-circle": "user-circle", "person-x": "user-minus", "phone": "device-mobile",
    "plus-circle": "plus-circle", "plus-lg": "plus", "printer": "printer", "receipt": "receipt", "receipt-cutoff": "receipt",
    "reply": "arrow-bend-up-left", "reply-fill": "arrow-bend-up-left", "save": "floppy-disk", "search": "magnifying-glass", "send": "paper-plane-tilt",
    "shield-check": "shield-check", "shield-exclamation": "shield-warning", "shield-lock": "lock-key", "shop": "storefront",
    "sliders": "sliders-horizontal", "speedometer2": "gauge", "square-fill": "square", "star": "star", "star-fill": "star", "star-half": "star-half",
    "table": "table", "tag": "tag", "tag-fill": "tag", "tags": "tag-simple", "telephone": "phone", "three-dots": "dots-three",
    "trash": "trash", "trash3": "trash", "trophy": "trophy", "truck": "truck", "upload": "upload-simple", "wrench": "wrench",
    "x": "x", "x-circle": "x-circle", "x-circle-fill": "x-circle", "x-lg": "x", "x-square": "x-square",
    # extras that Bootstrap pages commonly use
    "bell-fill": "bell", "person-fill": "user", "people-fill": "users-three", "gear-fill": "gear-six", "plus": "plus", "dash": "minus",
    "dash-lg": "minus", "pencil-square": "note-pencil", "upc-scan": "barcode", "upc": "barcode", "qr-code-scan": "qr-code", "camera": "camera",
    "bluetooth": "bluetooth", "wifi": "wifi-high", "wifi-off": "wifi-slash", "cloud-check": "cloud-check", "cloud-slash": "cloud-slash",
    "sun": "sun", "moon": "moon", "moon-stars": "moon-stars", "globe": "globe", "link": "link", "share": "share-network",
    "question-circle": "question", "power": "power", "lock": "lock", "unlock": "lock-open", "calendar3": "calendar", "geo-alt": "map-pin",
    "whatsapp": "whatsapp-logo", "chat": "chat", "bookmark": "bookmark-simple", "clipboard": "clipboard", "copy": "copy", "files": "files",
    "funnel-fill": "funnel", "sort-down": "sort-descending", "sort-up": "sort-ascending", "pie-chart": "chart-pie", "wallet": "wallet",
    "wallet2": "wallet", "piggy-bank": "piggy-bank", "coin": "coin", "percent": "percent", "basket": "basket", "bag-plus": "bag",
    "arrow-left-circle": "arrow-circle-left", "arrow-right-circle": "arrow-circle-right", "box-arrow-up-right": "arrow-square-out",
    "file-earmark-pdf": "file-pdf", "file-earmark-excel": "file-xls", "file-earmark-spreadsheet": "file-xls", "file-earmark-arrow-down": "file-arrow-down",
    "envelope-paper": "envelope-open", "person-plus": "user-plus", "building-gear": "buildings", "speedometer": "gauge",
    "facebook": "facebook-logo", "instagram": "instagram-logo", "twitter-x": "x-logo", "tiktok": "tiktok-logo", "globe2": "globe-simple",
}

# Small glyphs (chevrons, ticks, crosses, arrows) read better as one clean bold
# stroke, so they come from Phosphor Bold instead of the duotone set.
LINE_ONLY = {"chevron-down", "chevron-left", "chevron-right", "check", "check-lg", "check2", "check-all", "x", "x-lg",
             "plus-lg", "plus", "dash", "dash-lg", "arrow-left", "arrow-right", "arrow-up", "arrow-down", "list", "list-ul",
             "three-dots", "arrow-clockwise", "arrow-counterclockwise", "arrow-repeat", "arrow-left-right", "reply", "reply-fill"}

def main(src_dir):
    css = open(os.path.join(src_dir, "style.css"), encoding="utf-8").read()
    glyph = {}
    for name, layer, code in re.findall(r'\.ph-duotone\.ph-([a-z0-9-]+):(before|after)\s*\{\s*content:\s*"\\([0-9a-f]+)"', css):
        glyph.setdefault(name, {})[layer] = code
    missing = sorted({p for p in MAP.values() if p not in glyph})
    if missing:
        sys.exit("Unknown Phosphor names: " + ", ".join(missing))

    bold_css = open(os.path.join(src_dir, "..", "bold", "style.css"), encoding="utf-8").read()
    bold = dict(re.findall(r'\.ph-bold\.ph-([a-z0-9-]+):before\s*\{\s*content:\s*"\\([0-9a-f]+)"', bold_css))
    line_only = {b for b in LINE_ONLY if b in MAP}
    duo_map = {b: p for b, p in MAP.items() if b not in line_only}
    used = sorted({c for p in set(duo_map.values()) for c in glyph[p].values()})
    used_bold = sorted({bold[MAP[b]] for b in line_only})
    out_bold = os.path.join(ROOT, "assets/vendor/phosphor/phosphor-bold-subset.woff2")
    out_font = os.path.join(ROOT, "assets/vendor/phosphor/phosphor-duotone-subset.woff2")
    os.makedirs(os.path.dirname(out_font), exist_ok=True)
    subprocess.run([sys.executable, "-m", "fontTools.subset", os.path.join(src_dir, "Phosphor-Duotone.ttf"),
                    "--unicodes=" + ",".join("U+" + c for c in used), "--flavor=woff2",
                    "--output-file=" + out_font, "--no-hinting", "--layout-features="], check=True)
    subprocess.run([sys.executable, "-m", "fontTools.subset", os.path.join(src_dir, "..", "bold", "Phosphor-Bold.ttf"),
                    "--unicodes=" + ",".join("U+" + c for c in used_bold), "--flavor=woff2",
                    "--output-file=" + out_bold, "--no-hinting", "--layout-features="], check=True)

    rules = []
    for bi, ph in sorted(duo_map.items()):
        g = glyph[ph]
        rules.append(f'.bi.bi-{bi}::before{{content:"\\{g["before"]}"}}.bi.bi-{bi}::after{{content:"\\{g["after"]}"}}')
    sel = ",".join(f".bi.bi-{b}" for b in sorted(duo_map))
    lsel = ",".join(f".bi.bi-{b}" for b in sorted(line_only))
    head = f"""/* Generated by tools/build_icons.py. Edit MAP there, not this file.
   Bootstrap Icons class names, drawn with Phosphor duotone glyphs (MIT licence).
   The soft back layer and the outline both take the theme's accent gradient
   where a parent opts in with .bm-icon-grad (see glass.css). */
@font-face {{ font-family: "BM-Bold"; src: url("../vendor/phosphor/phosphor-bold-subset.woff2") format("woff2"); font-weight: normal; font-style: normal; font-display: block; }}
:is({lsel})::before {{ font-family: "BM-Bold" !important; font-weight: normal !important; }}
@font-face {{ font-family: "BM-Duotone"; src: url("../vendor/phosphor/phosphor-duotone-subset.woff2") format("woff2"); font-weight: normal; font-style: normal; font-display: block; }}
:is({sel})::before, :is({sel})::after {{ display: inline-block; font-family: "BM-Duotone" !important; font-weight: normal !important; font-style: normal; line-height: 1; vertical-align: -.125em; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }}
:is({sel})::before {{ opacity: .3; }}
:is({sel})::after {{ margin-left: -1em; }}
"""
    for bi in sorted(line_only):
        rules.append(f'.bi.bi-{bi}::before{{content:"\\{bold[MAP[bi]]}"}}')
    with open(os.path.join(ROOT, "assets/css/icons.css"), "w", encoding="utf-8") as f:
        f.write(head + "\n".join(rules) + "\n")
    print(f"{len(duo_map)} duotone + {len(line_only)} bold icons -> {os.path.getsize(out_font)} + {os.path.getsize(out_bold)} bytes")

if __name__ == "__main__":
    main(sys.argv[1] if len(sys.argv) > 1 else "package/src/duotone")
