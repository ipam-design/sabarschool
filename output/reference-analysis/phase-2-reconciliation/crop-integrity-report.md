# Crop integrity report

All section files were decoded, compared with recorded width/height, and compared pixel-for-pixel (RGB) against the original screenshot cropped using unchanged manifest coordinates. Every source bbox is within source bounds. The assistant separately opened and visually inspected each file.

| ID | Manifest bbox [x1,y1,x2,y2] | Dimensions | Exists/opens | Exact source pixels | Visual region/edge check | Classification |
|---|---|---|---|---|---|---|
| section-01 | [0, 0, 752, 476] | 752 × 476 | Yes/yes | Equal | Matches; expected band edges | VALID |
| section-02 | [0, 452, 752, 601] | 752 × 149 | Yes/yes | Equal | Matches; expected band edges | VALID |
| section-03 | [0, 577, 752, 744] | 752 × 167 | Yes/yes | Equal | Matches; expected band edges | VALID |
| section-04 | [0, 720, 752, 902] | 752 × 182 | Yes/yes | Equal | Matches; expected band edges | VALID |
| section-05 | [0, 878, 752, 1268] | 752 × 390 | Yes/yes | Equal | Matches; expected band edges | VALID |
| section-06 | [0, 1244, 752, 1461] | 752 × 217 | Yes/yes | Equal | Matches; expected band edges | VALID |
| section-07 | [0, 1437, 752, 1779] | 752 × 342 | Yes/yes | Equal | Matches; expected band edges | VALID |
| section-08 | [0, 1755, 752, 2029] | 752 × 274 | Yes/yes | Equal | Matches; expected band edges | VALID |
| section-09 | [0, 2005, 752, 2202] | 752 × 197 | Yes/yes | Equal | Matches; expected band edges | VALID |
| section-10 | [0, 2178, 752, 2474] | 752 × 296 | Yes/yes | Equal | Matches; expected band edges | VALID |

## Edge and truncation interpretation

No corruption, dimension mismatch, source mismatch or out-of-bounds truncation was found. Manifest bands overlap by 24px. They intentionally split resource gallery, quiz badge and signup photograph; these are not semantic component boundaries. Details are recorded for each ID in visual-inspection-report.md. Pixel equality establishes correct extraction, not semantic completeness of each band.

## Components

Zero component entries and zero component files. Component integrity/visual inspection is not applicable. Exact component coordinates were never supplied; no recovery or invented definitions were attempted.

## Preservation

Original and all 11 crop/overview image hashes unchanged. No regeneration required.
