#!/usr/bin/env bash
# Git Bash: start the API when `php` is not on PATH (common after winget install).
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
  echo "PHP was not found on PATH."
  echo "Install: winget install PHP.PHP.8.3"
  echo "Then close and reopen this terminal, or run: ./serve.sh from laravel/"
  exit 127
fi

exec php artisan serve --host=127.0.0.1 --port=8000 "$@"