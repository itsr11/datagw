#!/usr/bin/env python3
"""
Fast diagonal PDF watermarker for Data Gw using PyMuPDF (fitz).
Usage: python3 watermark_pdf.py <input_pdf> <output_pdf> <watermark_text>
"""
import sys

def main() -> int:
    if len(sys.argv) < 4:
        print("Usage: watermark_pdf.py <input> <output> <text>", file=sys.stderr)
        return 2

    in_path, out_path, text = sys.argv[1], sys.argv[2], sys.argv[3]

    try:
        import fitz  # PyMuPDF
    except ImportError:
        print("PyMuPDF (fitz) is not installed", file=sys.stderr)
        return 3

    doc = fitz.open(in_path)
    try:
        if doc.is_encrypted:
            print("Encrypted PDF cannot be watermarked", file=sys.stderr)
            return 4

        for page in doc:
            rect = page.rect
            font_size = max(10, min(14, int(rect.width * 0.02)))
            rows = [0.22, 0.50, 0.78]
            for ratio in rows:
                y = rect.height * ratio
                box = fitz.Rect(20, y - 30, rect.width - 20, y + 30)
                page.insert_textbox(
                    box,
                    text,
                    fontsize=font_size,
                    fontname="cour",
                    color=(0.75, 0.07, 0.24),
                    fill_opacity=0.32,
                    align=fitz.TEXT_ALIGN_CENTER,
                    rotate=0,
                    overlay=True,
                )

        doc.save(out_path, deflate=True, garbage=3)
    finally:
        doc.close()

    return 0


if __name__ == "__main__":
    sys.exit(main())
