#!/usr/bin/env bash
# Quality + security gate. Run before every commit/release:  bash scripts/check.sh
set -euo pipefail
cd "$(dirname "$0")/.."
PHP=${PHP:-php}
fail=0

echo "1/4 PHP syntax"
while IFS= read -r f; do
  out=$($PHP -l "$f" 2>&1) || { echo "$out"; fail=1; }
done < <(find wp-content -name '*.php')

echo "2/4 Hard-coded secrets"
if grep -rnEi "(api[_-]?key|secret|passkey|password)['\"]?\s*(=>|=)\s*['\"][A-Za-z0-9_\-]{16,}" wp-content --include=*.php | grep -vE "=>\s*'awivest_[a-z_]+'"; then
  echo "Possible hard-coded secret above"; fail=1; fi

echo "3/4 Dangerous functions"
if grep -rnE "\b(eval|assert|create_function|shell_exec|passthru|system|popen|proc_open)\s*\(" wp-content --include=*.php | grep -v '^\s*//'; then
  echo "Review the calls above"; fail=1; fi

echo "4/4 Unprepared SQL with request data"
if grep -rnE "wpdb->(query|get_results|get_var|get_row|get_col)\([^)]*\\\$_(GET|POST|REQUEST|COOKIE)" wp-content --include=*.php; then
  echo "SQL built from request data"; fail=1; fi

[ $fail -eq 0 ] && echo "All checks passed" || { echo "Checks FAILED"; exit 1; }
