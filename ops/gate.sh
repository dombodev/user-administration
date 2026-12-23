#!/bin/sh
# Local gate: code style, static analysis and tests, on the working tree as it is
# now. There is no hosted CI, so this is the only automated check.
# It builds its own image and runs without a network, so it cannot reach the
# development database; the tests need none. Only the package audit goes online.
set -eu
cd "$(dirname "$0")/.."

IMAGE=user_administration_gate
logs=$(mktemp -d)
trap 'rm -rf "$logs"' EXIT

# Settings come from .env.example, never from the real .env
check() {
  docker run --rm --network none "$IMAGE" sh -c 'cp .env.example .env && exec "$@"' gate "$@"
}

echo "==> build"
docker build --quiet --tag "$IMAGE" . >"$logs/build" 2>&1 || { cat "$logs/build" >&2; exit 1; }

# The checks don't depend on each other, so they run side by side
check vendor/bin/phpcs >"$logs/style" 2>&1 & style=$!
check vendor/bin/phpstan analyse --no-progress --memory-limit=1G >"$logs/analysis" 2>&1 & analysis=$!
check vendor/bin/phpunit --do-not-cache-result >"$logs/tests" 2>&1 & tests=$!

docker run --rm "$IMAGE" composer audit --locked >"$logs/audit" 2>&1 & audit=$!

failed=""
echo "==> code style";      wait "$style"    || failed="$failed code-style";      cat "$logs/style"
echo "==> static analysis"; wait "$analysis" || failed="$failed static-analysis"; cat "$logs/analysis"
echo "==> tests";           wait "$tests"    || failed="$failed tests";           cat "$logs/tests"
echo "==> package audit";   wait "$audit"    || failed="$failed package-audit";   tail -3 "$logs/audit"

if [ -n "$failed" ]; then
  echo "Gate failed:$failed" >&2
  exit 1
fi
echo "Gate passed: code style, static analysis, tests, package audit. Skipped: nothing. Database used: none."
