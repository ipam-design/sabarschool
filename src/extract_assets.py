"""Image-only reference crops. Bounds are manual implementation estimates, not Phase 1 measurements."""
from pathlib import Path
from PIL import Image
root = Path(__file__).resolve().parent
image = Image.open(root.parent / 'references/reference.png')
# Screenshot-derived imagery only; headings, body copy and controls remain live HTML.
crops = {
    'hero-girl': (68, 208, 257, 422),
    'hero-boy': (518, 168, 673, 384),
    'book-cat': (109, 734, 222, 894),
    'book-wings': (250, 734, 362, 894),
    'book-dog': (392, 734, 504, 894),
    'book-wild': (534, 734, 646, 894),
    'skateboard': (405, 951, 614, 1204),
    'quiz-family': (102, 1263, 390, 1456),
    'student-jaydn': (103, 1603, 194, 1720),
    'student-lisa': (296, 1603, 390, 1720),
    'student-sophia': (491, 1603, 584, 1720),
    'platform-badges': (101, 1856, 370, 1946),
    'company-badges': (386, 1856, 651, 1946),
    'classroom': (376, 1988, 716, 2198),
    'planet': (657, 167, 698, 210),
}
(root / 'assets').mkdir(exist_ok=True)
for name, bounds in crops.items():
    image.crop(bounds).save(root / 'assets' / f'{name}.png')
