# Phase 4 — Mechanical Validation

Run the validator against DESIGN.md:

```bash
npx -y @google/design.md lint DESIGN.md
```

If the CLI supports the requested export format in the installed version:

```bash
npx -y @google/design.md export --format css-tailwind DESIGN.md > theme.css
```

Treat lint and visual validation as separate gates.

- Errors: fix before proceeding.
- Warnings: inspect and resolve when justified by evidence.
- Informational output: review; do not blindly change accurate tokens.
- Never alter measured colors or dimensions merely to silence a warning.
- Record CLI version and validation output in the project log.

A clean lint result proves schema/tool consistency only. It does not prove screenshot fidelity.
