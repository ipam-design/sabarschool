#!/usr/bin/env bash
set -euo pipefail

if [[ $# -lt 1 ]]; then
  echo "Usage: $0 reference.png [output-dir] [dpr]" >&2
  exit 2
fi
IMAGE="$1"
OUT_DIR="${2:-output}"
DPR="${3:-1}"
mkdir -p "$OUT_DIR"
python "$(dirname "$0")/design_extract.py" "$IMAGE" \
  --dpr "$DPR" \
  --out "$OUT_DIR/measurements.json" \
  --crop-dir "$OUT_DIR/crops" \
  --debug-dir "$OUT_DIR/debug"
echo "Extraction complete: $OUT_DIR/measurements.json"
echo "Next: run VLM analysis using prompts/phase-2-vision-crops.md"
