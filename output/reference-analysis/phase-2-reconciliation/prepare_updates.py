import json
from pathlib import Path
R=Path(__file__).resolve().parents[3]
edits=[]
for rel in ['output/reference-analysis/measurements.json','output/reference-analysis/phase-2/component-analysis.json','output/reference-analysis/phase-2/design-tokens.json']:
 raw=(R/rel).read_text(); d=json.loads(raw)
 if 'crop_manifest_path' in d:
  d['crop_manifest_path']='output/reference-analysis/crop_manifest.json'
  d['crop_manifest']=json.loads((R/'output/reference-analysis/crop_manifest.json').read_text())
  for c in d['section_candidates']: c['file']='output/crops/'+c['file']
 if 'measurement_conflicts' in d:
  c=next(c for c in d['measurement_conflicts'] if c['id']=='MC-01')
  c.update(status='resolved',handling='Filesystem audit resolved the manifest reference; historical recorded_value retained.',corrected_value='output/reference-analysis/crop_manifest.json')
 if 'input_validation' in d:
  d['analysis_status']='complete_for_defined_manifest_crops'
  d['evidence_policy']='Original screenshot and all ten section crops visually inspected. No component crops defined; component observations use section evidence. Exact component bounds remain null.'
  d['input_validation'].update(path_resolution='Project-root-relative manifest paths resolved from artifact_paths.PROJECT_ROOT; crop_root is output/crops.',section_crops_inspected=10,missing_crops=[],inspection_report='output/reference-analysis/phase-2-reconciliation/visual-inspection-report.md')
  for s in d['page_structure']:
   s.update(crop_status='VALID',evidence_source=f"output/crops/sections/{s['crop_id']}.png; references/reference.png",classification_basis='Semantic inference from visually inspected section crop and original screenshot')
  for c in d['component_classification']: c['evidence_source']=f"output/crops/sections/{c['crop_id']}.png; references/reference.png"
 # Small line-range edits keep unchanged measured evidence untouched.
 import difflib
 old=raw.splitlines(keepends=True); new=(json.dumps(d,indent=2,ensure_ascii=False)+'\n').splitlines(keepends=True)
 changes=[]
 for tag,i,j,k,l in difflib.SequenceMatcher(None,old,new,autojunk=False).get_opcodes():
  if tag!='equal':
   # retain context so insertions and repeated values match uniquely
   lo=max(0,i-1); hi=min(len(old),j+1); nl=max(0,k-1); nh=min(len(new),l+1)
   while raw.count(''.join(old[lo:hi])) != 1:
    lo=max(0,lo-1); hi=min(len(old),hi+1); nl=max(0,nl-1); nh=min(len(new),nh+1)
   changes.append((lo,hi,nl,nh))
 merged=[]
 for x in changes:
  if merged and x[0]<=merged[-1][1]:
   a,b,c,e=merged.pop();merged.append((a,max(b,x[1]),c,max(e,x[3])))
  else:merged.append(x)
 edits.append({'path':rel,'edits':[{'oldText':''.join(old[i:j]),'newText':''.join(new[k:l])} for i,j,k,l in merged]})
(R/'output/reference-analysis/phase-2-reconciliation/pending-edits.json').write_text(json.dumps(edits))
print('Prepared edits for',len(edits),'artifacts')
