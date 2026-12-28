#!/usr/bin/env bash
# Run any artisan command when `php` is missing from PATH (Git Bash on Windows).
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

if ! command -v php >/dev/null 2>&1; then
  for d in /c/Users/"$USERNAME"/AppData/Local/Microsoft/WinGet/Packages/PHP.PHP.8.3*; do
    if [ -x "$d/php.exe" ]; then
      export PATH="$d:$PATH"
      break
    fi
  done
fi

if ! command -v php >/dev/null 2>&1; then
  echo "PHP was not found on PATH. Use: winget install PHP.PHP.8.3"
  exit 127
fi

exec php artisan "$@"