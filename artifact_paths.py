"""Project-root-relative artifact paths, independent of the caller's cwd."""
from pathlib import Path

PROJECT_ROOT = Path(__file__).resolve().parent


def project_path(value):
    path = Path(value)
    return path.resolve() if path.is_absolute() else (PROJECT_ROOT / path).resolve()


def project_relative(value):
    return project_path(value).relative_to(PROJECT_ROOT).as_posix()
