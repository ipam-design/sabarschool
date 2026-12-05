"""Read-only pre-reconciliation inventory; never modifies source images."""
import hashlib, json
from pathlib import Path
from PIL import Image, ImageChops
ROOT = Path(__file__).resolve().parents[3]
OUT = Path(__file__).resolve().parent
manifest = json.loads((ROOT/'output/reference-analysis/crop_manifest.json').read_text())
files = sorted(p for p in (ROOT/'output/crops').rglob('*') if p.is_file())
records = []
with Image.open(ROOT/'references/reference.png') as source:
    source.load()
    for p in files:
        record = {'path': p.relative_to(ROOT).as_posix(), 'bytes': p.stat().st_size,
                  'sha256': hashlib.sha256(p.read_bytes()).hexdigest()}
        matches = [c for c in manifest['crops'] if Path(c['file']).name == p.name]
        record['manifest_ids'] = [c['id'] for c in matches]
        try:
            with Image.open(p) as im:
                im.load()
                record.update(format=im.format, dimensions=list(im.size), opens=True)
                if matches:
                    box = matches[0]['bbox_px']
                    record['dimensions_match'] = im.size == (box[2]-box[0], box[3]-box[1])
                    expected = source.crop(box).convert('RGB')
                    record['source_pixels_equal'] = im.size == expected.size and ImageChops.difference(im.convert('RGB'), expected).getbbox() is None
        except Exception as exc:
            record.update(opens=False, error=str(exc))
        records.append(record)
tracked = [ROOT/'references/reference.png', *files, ROOT/'output/reference-analysis/measurements.json', ROOT/'output/reference-analysis/crop_manifest.json', *sorted((ROOT/'output/reference-analysis/phase-2').glob('*')), ROOT/'design_extract.py', ROOT/'assemble_specs.py', ROOT/'run_extract.sh', ROOT/'README.md', ROOT/'prompts/phase-2-vision-crops.md', ROOT/'prompts/phase-2_newer.md', ROOT/'prompts/phase-2-vision-analysis-merged.md']
backup = OUT/'originals'
for p in tracked:
    if p.suffix not in ('.png', '.jpg'):
        dest = backup/p.relative_to(ROOT)
        dest.parent.mkdir(parents=True, exist_ok=True)
        if dest.exists():
            raise RuntimeError(f'Refusing to overwrite backup: {dest}')
        dest.write_bytes(p.read_bytes())
result = {'source_sha256': hashlib.sha256((ROOT/'references/reference.png').read_bytes()).hexdigest(), 'files': records, 'before_hashes': {p.relative_to(ROOT).as_posix(): hashlib.sha256(p.read_bytes()).hexdigest() for p in tracked}, 'component_files': sum(1 for p in files if 'components' in p.parts), 'manifest_component_entries': sum(c['type'].startswith('component') for c in manifest['crops'])}
(OUT/'audit-baseline.json').write_text(json.dumps(result, indent=2)+'\n')
print(json.dumps({k:v for k,v in result.items() if k not in ('files','before_hashes')}, indent=2))
for r in records:
    print(r['path'], r['bytes'], r.get('dimensions'), 'opens=',r['opens'], 'equal=',r.get('source_pixels_equal'), 'ids=',r['manifest_ids'])
