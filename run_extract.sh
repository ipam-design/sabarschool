#!/usr/bin/env bash
set -euo pipefail

if [[ $# -lt 1 ]]; then
  echo "Usage: $0 reference.png [output-dir] [dpr]" >&2
  exit 2
fi
PROJECT_ROOT="$(cd "$(dirname "$0")" && pwd)"
cd "$PROJECT_ROOT"
IMAGE="$1"
OUT_DIR="${2:-output}"
DPR="${3:-1}"
mkdir -p "$OUT_DIR/reference-analysis"
python "$(dirname "$0")/design_extract.py" "$IMAGE" \
  --dpr "$DPR" \
  --out "$OUT_DIR/reference-analysis/measurements.json" \
  --crop-dir "$OUT_DIR/crops" \
  --manifest-path "$OUT_DIR/reference-analysis/crop_manifest.json" \
  --debug-dir "$OUT_DIR/debug"
echo "Extraction complete: $OUT_DIR/reference-analysis/measurements.json"
echo "Next: run VLM analysis using prompts/phase-2-vision-crops.md"
