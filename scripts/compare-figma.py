#!/usr/bin/env python3
"""Capture a local page and build an interactive Figma screenshot comparison."""

from __future__ import annotations

import argparse
import re
import sys
from pathlib import Path


def dimensions(path: Path) -> tuple[int, int]:
    try:
        from PIL import Image
    except ImportError as exc:
        raise SystemExit("Falta Pillow. Instálalo con: python3 -m pip install Pillow") from exc
    with Image.open(path) as image:
        return image.size


def main() -> int:
    parser = argparse.ArgumentParser(
        description="Captura localhost y crea una comparativa deslizable con una imagen de Figma."
    )
    parser.add_argument("reference", type=Path, help="PNG/JPG exportado de Figma")
    parser.add_argument("--url", default="http://localhost:8080/", help="URL de la página local")
    parser.add_argument("--output", type=Path, help="Carpeta de salida (por defecto: artifacts/figma-comparison/<nombre>)")
    parser.add_argument("--viewport", help="Viewport en píxeles, por ejemplo 1440x900; por defecto usa el ancho de Figma")
    parser.add_argument("--full-page", action="store_true", help="Captura la página completa en lugar del viewport visible")
    args = parser.parse_args()

    reference = args.reference.resolve()
    if not reference.is_file():
        parser.error(f"No existe la imagen de referencia: {reference}")
    ref_width, ref_height = dimensions(reference)
    if args.viewport:
        match = re.fullmatch(r"(\d+)x(\d+)", args.viewport)
        if not match:
            parser.error("--viewport debe tener formato ANCHOxALTO, por ejemplo 1440x900")
        width, height = map(int, match.groups())
    else:
        width, height = ref_width, min(ref_height, 1200)

    name = re.sub(r"[^a-zA-Z0-9_-]+", "-", reference.stem).strip("-").lower()
    output = (args.output or Path("artifacts/figma-comparison") / name).resolve()
    output.mkdir(parents=True, exist_ok=True)
    capture = output / "web.png"
    report = output / "comparacion.html"

    try:
        from playwright.sync_api import sync_playwright
    except ImportError:
        print("Falta Playwright para Python. Instálalo con: python3 -m pip install playwright && python3 -m playwright install chromium", file=sys.stderr)
        return 2

    try:
        with sync_playwright() as playwright:
            browser = playwright.chromium.launch(headless=True)
            page = browser.new_page(viewport={"width": width, "height": height}, device_scale_factor=1)
            page.goto(args.url, wait_until="networkidle", timeout=60000)
            page.screenshot(path=str(capture), full_page=args.full_page)
            browser.close()
    except Exception as exc:
        print(f"No se pudo capturar {args.url}: {exc}", file=sys.stderr)
        return 1

    ref_rel = reference.as_uri()
    web_rel = capture.as_uri()
    report.write_text(f'''<!doctype html>
<html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Comparativa Figma — {reference.stem}</title>
<style>
*{{box-sizing:border-box}}body{{margin:0;background:#202522;color:#fff;font:15px system-ui,sans-serif}}
header{{position:sticky;top:0;z-index:2;background:#202522;padding:12px 20px;display:flex;gap:18px;align-items:center;flex-wrap:wrap}}
h1{{font-size:16px;margin:0}}label{{display:flex;gap:10px;align-items:center}}input{{width:220px}}
.stage{{margin:0 auto;max-width:100%;width:min({ref_width}px,100vw);position:relative;line-height:0}}
.stage img{{display:block;width:100%;height:auto}}.web{{position:absolute;inset:0;overflow:hidden;width:50%}}.web img{{max-width:none;width:{ref_width}px}}
.caption{{position:fixed;right:12px;bottom:12px;background:#000a;padding:8px 12px;border-radius:6px;font-size:12px}}
</style><header><h1>Figma ↔ Web · {reference.stem}</h1><label>Superposición <input id="blend" type="range" min="0" max="100" value="50"><output id="value">50%</output></label><span>{width}×{height} viewport · referencia {ref_width}×{ref_height}</span></header>
<main class="stage"><img src="{ref_rel}" alt="Diseño de referencia de Figma"><div class="web" id="web"><img src="{web_rel}" alt="Captura de la web local"></div></main><div class="caption">Desliza para revelar la web sobre Figma</div>
<script>const s=document.querySelector('#blend'),w=document.querySelector('#web'),v=document.querySelector('#value');s.oninput=()=>{{w.style.width=s.value+'%';v.value=s.value+'%'}};</script></html>''', encoding="utf-8")
    print(f"Captura: {capture}\nComparativa: {report}\nAbre comparacion.html en el navegador.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
