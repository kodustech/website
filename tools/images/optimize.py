#!/usr/bin/env python3
"""Build right-sized WebP copies of theme images into kodus-child/assets/img/opt/.

Originals stay untouched (other pages still use them). Each variant is ~2x its
largest rendered CSS width, so it stays sharp on retina screens without
shipping 2-3k px sources to a 100px slot.

    python3 tools/images/optimize.py      # needs Pillow with WebP support

Images drawn with `image-rendering: pixelated` are downscaled with nearest
neighbour, the same sampling the browser already applied, so the pixel look
doesn't change. Logos and icons use Lanczos.
"""
from pathlib import Path
from PIL import Image

IMG = Path(__file__).resolve().parents[2] / "kodus-child/assets/img"
OUT = IMG / "opt"

# source (relative to assets/img), target width, pixel-art?
# Target width = 2x the widest CSS width the image is rendered at.
VARIANTS = [
    # pricing plan cards (172px), token-info visuals, coins, builders CTA
    ("kody-community2.webp", 344, True),
    ("kody-team.webp", 344, True),
    ("kody-enterprise.webp", 344, True),
    ("kody-porta.webp", 236, True),
    ("kody-montanha.webp", 236, True),
    ("kody-painel.webp", 216, True),
    ("kody-rocket.webp", 496, True),
    ("coin.webp", 50, True),
    # home: hero paws, feature kodys, VCR carousel, security castle
    ("kody-paws.webp", 220, True),
    ("kody-love.webp", 210, True),
    ("kody-config.webp", 256, True),
    ("kody-taxa.webp", 256, True),
    ("kody-poeta.webp", 256, True),
    ("kody-money.webp", 256, True),
    ("kody-good-vibes.webp", 280, True),
    ("kody-noise.webp", 280, True),
    ("kody-waiting.webp", 280, True),
    ("castle.webp", 560, True),
    ("kody-guard.webp", 260, True),
    # home model marquee (.track-icon, 36px)
    ("anthropic.webp", 72, False),
    ("claude-ai.webp", 72, False),
    ("deepsek.webp", 72, False),
    ("gemini.webp", 72, False),
    ("grok.webp", 72, False),
    ("meta.webp", 72, False),
    ("open-ai.webp", 72, False),
    ("zai.webp", 72, False),
    # nav/footer logo (28px tall)
    ("kodus_dark.webp", 162, False),
]

# Trusted-by logo carousel: logos render 34-48px tall -> 96px tall copies.
LOGO_HEIGHT = 96
LOGOS = [
    "logos_new/frame_7.webp", "logos_new/frame_9.webp", "clickbus.png",
    "logos_new/lerian_v2.webp", "logos_new/notificacoes.webp", "logos_new/frame_19.webp",
    "logos_new/frame_10.webp", "logos_new/frame_8.webp", "logos_new/frame_11.webp",
    "logos_new/ikatec.webp", "logos_new/doji.webp", "logos_new/brendi_v2.webp",
    "logos_new/maino.webp", "logos_new/purple_metrics.webp", "logos_new/r10.webp",
    "logos_new/frame_16.webp", "logos_new/cred.webp", "logos_new/vixt.webp",
    "logos_new/frame_12.webp", "logos_new/frame_13.webp", "logos_new/frame_14.webp",
    "logos_new/frame_17.webp", "logos_new/quintoandar.png", "logos_new/dsr.webp",
]


def save(im: Image.Image, dest: Path, lossless_ok: bool) -> int:
    dest.parent.mkdir(parents=True, exist_ok=True)
    im.save(dest, "WEBP", quality=90, alpha_quality=100, method=6)
    size = dest.stat().st_size
    if lossless_ok:
        # Small flat images are often smaller lossless; keep whichever wins.
        tmp = dest.with_suffix(".tmp.webp")
        im.save(tmp, "WEBP", lossless=True, method=6)
        if tmp.stat().st_size < size:
            tmp.replace(dest)
            size = dest.stat().st_size
        else:
            tmp.unlink()
    return size


def variant_name(src: str, w: int) -> Path:
    p = Path(src)
    return OUT / p.parent / f"{p.stem}-{w}.webp"


def main() -> None:
    for src, width, pixel in VARIANTS:
        im = Image.open(IMG / src).convert("RGBA")
        if im.width > width:
            h = round(im.height * width / im.width)
            im = im.resize((width, h), Image.NEAREST if pixel else Image.LANCZOS)
        dest = variant_name(src, im.width)
        size = save(im, dest, True)
        print(f"{src:28} {Image.open(IMG / src).size} -> {im.size} {size // 1024} KB  {dest.relative_to(IMG)}")

    for src in LOGOS:
        im = Image.open(IMG / src).convert("RGBA")
        if im.height > LOGO_HEIGHT:
            w = round(im.width * LOGO_HEIGHT / im.height)
            im = im.resize((w, LOGO_HEIGHT), Image.LANCZOS)
        dest = variant_name(src, im.width)
        size = save(im, dest, True)
        print(f"{src:28} -> {im.size} {size // 1024} KB  {dest.relative_to(IMG)}")


if __name__ == "__main__":
    main()
