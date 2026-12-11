"""Build script for resources/3d/*.sculta -> public/models/*.glb, *.png (transparent), *.webp."""

from collections import deque
from pathlib import Path
import shutil
import subprocess
import sys

from PIL import Image

ROOT = Path(__file__).resolve().parent.parent
SRC_DIR = ROOT / "resources" / "3d"
OUT_DIR = ROOT / "public" / "models"


def clean_sculta_png(png_path: Path, webp_path: Path) -> None:
    """Strip studio gradient background and top-left 'ISO' label, then crop/center cleanly."""
    img = Image.open(png_path).convert("RGBA")
    w, h = img.size
    px = img.load()

    # Sample top-right and bottom-right studio background (handles subtle vertical studio gradient)
    top_bg = px[w - 1, 0][:3]
    bot_bg = px[w - 1, h - 1][:3]

    # Erase top-left 'ISO' view label using top studio background color
    for y in range(min(40, h)):
        for x in range(min(76, w)):
            px[x, y] = (*top_bg, 255)

    def is_studio_bg(r: int, g: int, b: int) -> bool:
        # Sculta studio background is cool light neutral gray (all channels >= 215, low saturation)
        if min(r, g, b) < 210:
            return False
        if max(r, g, b) - min(r, g, b) > 22:
            return False
        d_top = abs(r - top_bg[0]) + abs(g - top_bg[1]) + abs(b - top_bg[2])
        d_bot = abs(r - bot_bg[0]) + abs(g - bot_bg[1]) + abs(b - bot_bg[2])
        return min(d_top, d_bot) <= 32

    # Flood-fill from all 4 borders so enclosed parchment/white pages are never touched
    visited = [[False] * w for _ in range(h)]
    queue: deque[tuple[int, int]] = deque()
    for x in range(w):
        queue.append((x, 0))
        queue.append((x, h - 1))
    for y in range(h):
        queue.append((0, y))
        queue.append((w - 1, y))

    while queue:
        cx, cy = queue.popleft()
        if visited[cy][cx]:
            continue
        r, g, b, _ = px[cx, cy]
        if is_studio_bg(r, g, b):
            visited[cy][cx] = True
            px[cx, cy] = (r, g, b, 0)
            for nx, ny in ((cx - 1, cy), (cx + 1, cy), (cx, cy - 1), (cx, cy + 1)):
                if 0 <= nx < w and 0 <= ny < h and not visited[ny][nx]:
                    queue.append((nx, ny))

    # Crop to opaque content and re-center with comfortable padding on 512x512 canvas
    bbox = img.getbbox()
    if bbox:
        cropped = img.crop(bbox)
        cw, ch = cropped.size
        target = 512
        inner = int(target * 0.86)
        scale = min(inner / cw, inner / ch)
        nw, nh = max(1, int(cw * scale)), max(1, int(ch * scale))
        resized = cropped.resize((nw, nh), Image.Resampling.LANCZOS)
        canvas = Image.new("RGBA", (target, target), (0, 0, 0, 0))
        canvas.paste(resized, ((target - nw) // 2, (target - nh) // 2), resized)
        img = canvas

    img.save(png_path, format="PNG", optimize=True)
    img.save(webp_path, format="WEBP", quality=88, method=6)


def main() -> int:
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    npx = shutil.which("npx") or "npx"
    files = sorted(SRC_DIR.glob("*.sculta"))
    if not files:
        print("No .sculta files found.")
        return 1

    for sculta_file in files:
        stem = sculta_file.stem
        glb_out = OUT_DIR / f"{stem}.glb"
        png_out = OUT_DIR / f"{stem}.png"
        webp_out = OUT_DIR / f"{stem}.webp"

        cmd = [
            npx,
            "-y",
            "sculta-3d",
            "eval",
            "--strict",
            "--critique",
            "--view",
            "iso",
            "--size",
            "512",
            "--out",
            str(glb_out),
            "--render",
            str(png_out),
            str(sculta_file),
        ]
        print(f"Building {stem}...")
        res = subprocess.run(cmd, cwd=str(ROOT), capture_output=True, text=True)
        if res.stdout.strip():
            print(res.stdout.strip())
        if res.stderr.strip():
            print(res.stderr.strip(), file=sys.stderr)
        if res.returncode != 0:
            print(f"FAILED building {stem} (exit {res.returncode})", file=sys.stderr)
            return res.returncode

        clean_sculta_png(png_out, webp_out)
        print(
            f"  -> {glb_out.name} ({glb_out.stat().st_size} B), "
            f"{png_out.name} ({png_out.stat().st_size} B), "
            f"{webp_out.name} ({webp_out.stat().st_size} B)"
        )

    return 0


if __name__ == "__main__":
    raise SystemExit(main())
