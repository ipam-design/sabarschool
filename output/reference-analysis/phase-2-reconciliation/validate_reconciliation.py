"""Read-only structural validation plus separately recorded visual-evidence checks."""
import hashlib,json,sys
from pathlib import Path
from PIL import Image,ImageChops
ROOT=Path(__file__).resolve().parents[3]
sys.path.insert(0,str(ROOT))
from artifact_paths import project_path
OUT=Path(__file__).resolve().parent
errors=[]
def check(ok,msg):
 if not ok: errors.append(msg)
def load(rel): return json.loads(project_path(rel).read_text())
def digest(p): return hashlib.sha256(p.read_bytes()).hexdigest()
baseline=load('output/reference-analysis/phase-2-reconciliation/audit-baseline.json')
m=load('output/reference-analysis/crop_manifest.json'); measurements=load('output/reference-analysis/measurements.json')
check(project_path(measurements['crop_manifest_path']).is_file(),'manifest reference missing')
check(measurements['crop_manifest']==m,'embedded manifest differs')
check(len({c['id'] for c in m['crops']})==len(m['crops']),'duplicate IDs')
sections=[c for c in m['crops'] if c['type']=='section']
check({c['id'] for c in sections}=={f'section-{i:02}' for i in range(1,11)},'expected section set differs')
source=Image.open(project_path(m['source']));source.load()
check(list(source.size)==m['image_size_px'],'source dimensions differ')
for c in m['crops']:
 p=project_path(c['file']);check(p.is_file(),f"missing {c['id']}")
 check(not Path(c['file']).is_absolute() and '..' not in Path(c['file']).parts,'noncanonical image path')
 with Image.open(p) as im:
  im.load();x1,y1,x2,y2=c['bbox_px']
  check(0<=x1<x2<=source.width and 0<=y1<y2<=source.height,f"invalid bounds {c['id']}")
  check(im.size==(x2-x1,y2-y1),f"dimension mismatch {c['id']}")
  check(im.size==source.crop(c['bbox_px']).size and ImageChops.difference(im.convert('RGB'),source.crop(c['bbox_px']).convert('RGB')).getbbox() is None,f"pixel mismatch {c['id']}")
 for p0 in [c.get('parent')]:
  if p0: check(p0 in {v['id'] for v in m['crops']},'invalid parent')
check(measurements['section_candidates']==sections,'section candidate copies differ')
for rel,h in baseline['before_hashes'].items():
 if rel.endswith('.png'): check(digest(project_path(rel))==h,f'image hash changed: {rel}')
jsons=[project_path('output/reference-analysis/measurements.json'),project_path('output/reference-analysis/crop_manifest.json'),*project_path('output/reference-analysis/phase-2').glob('*.json')]
for p in jsons: json.loads(p.read_text())
structural=list(errors)
# This checks the recorded inspection, never substitutes decoding for visual review.
report=(OUT/'visual-inspection-report.md').read_text()
for c in sections: check('### '+c['id'] in report,f"no visual record {c['id']}")
a=load('output/reference-analysis/phase-2/component-analysis.json')
check(a['input_validation']['section_crops_inspected']==10,'inspection count differs')
check(a['input_validation']['component_crops_inspected']==0,'component inspection count differs')
check(not list(project_path('output/crops/components').rglob('*')),'unexpected component files')
ids={c['id'] for c in m['crops']}
def refs(x):
 if isinstance(x,dict):
  for k,v in x.items():
   if k in ('crop_id','parent_section_id') and v is not None: check(v in ids,'invalid evidence id '+str(v))
   if k=='crop_ids':
    for v0 in v: check(v0 in ids,'invalid evidence id '+str(v0))
   refs(v)
 elif isinstance(x,list):
  for v in x:refs(v)
refs(a)
old=load('output/reference-analysis/phase-2-reconciliation/originals/output/reference-analysis/phase-2/design-tokens.json')
new=load('output/reference-analysis/phase-2/design-tokens.json')
check({k:v for k,v in old.items() if k!='measurement_conflicts'}=={k:v for k,v in new.items() if k!='measurement_conflicts'},'styling tokens changed')
result={'structural_pass':not structural,'evidence_record_pass':len(errors)==len(structural),'section_images':10,'component_images':0,'json_files_checked':len(jsons),'source_sha256':digest(project_path(m['source'])),'errors':errors}
(OUT/'validation-results.json').write_text(json.dumps(result,indent=2)+'\n')
print(json.dumps(result,indent=2))
sys.exit(bool(errors))
