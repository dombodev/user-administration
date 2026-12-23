#!/bin/sh
# Local gate: code style, static analysis and tests, on the working tree as it is
# now. There is no hosted CI, so this is the only automated check.
# It builds its own image and starts its own MySQL in memory, on a network the
# development database isn't part of. Only the package audit goes online.
set -eu
cd "$(dirname "$0")/.."

IMAGE=user_administration_gate
PROJECT=user_administration_gate
logs=$(mktemp -d)

compose() {
  docker compose --env-file .env.example -p "$PROJECT" --profile test "$@"
}
trap 'compose down >/dev/null 2>&1; rm -rf "$logs"' EXIT

# Settings come from .env.example, never from the real .env
check() {
  docker run --rm --network none "$IMAGE" sh -c 'cp .env.example .env && exec "$@"' gate "$@"
}

echo "==> build"
# An interrupted run can leave a container behind that no longer starts
compose down >/dev/null 2>&1
compose up -d --build --wait mysql_test >"$logs/database" 2>&1 & database=$!
docker build --quiet --tag "$IMAGE" . >"$logs/build" 2>&1 || { cat "$logs/build" >&2; exit 1; }

# The checks don't depend on each other, so they run side by side
check vendor/bin/phpcs >"$logs/style" 2>&1 & style=$!
check vendor/bin/phpstan analyse --no-progress --memory-limit=1G >"$logs/analysis" 2>&1 & analysis=$!
docker run --rm "$IMAGE" composer audit --locked >"$logs/audit" 2>&1 & audit=$!

wait "$database" || { cat "$logs/database" >&2; compose logs --tail 20 mysql_test >&2; exit 1; }
docker run --rm --network "${PROJECT}_user_administration_test" \
  -e DB_HOST=mysql_test -e DB_DATABASE=user_administration_test -e DB_USER=test_user -e DB_PASSWORD=test_only \
  "$IMAGE" sh -c 'cp .env.example .env && exec vendor/bin/phpunit --do-not-cache-result --fail-on-skipped' \
  >"$logs/tests" 2>&1 & tests=$!

failed=""
echo "==> code style";      wait "$style"    || failed="$failed code-style";      cat "$logs/style"
echo "==> static analysis"; wait "$analysis" || failed="$failed static-analysis"; cat "$logs/analysis"
echo "==> tests";           wait "$tests"    || failed="$failed tests";           cat "$logs/tests"
echo "==> package audit";   wait "$audit"    || failed="$failed package-audit";   tail -3 "$logs/audit"

if [ -n "$failed" ]; then
  echo "Gate failed:$failed" >&2
  exit 1
fi
echo "Gate passed: code style, static analysis, tests, package audit. Skipped: nothing. Database used: its own, in memory."
