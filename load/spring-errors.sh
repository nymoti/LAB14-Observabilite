#!/usr/bin/env bash
set -euo pipefail
for ((request=0; request<340; request++)); do
  status=$(curl --silent --show-error --max-time 5 -o /dev/null -w '%{http_code}' "${SPRING_URL:-http://127.0.0.1:8081}/api/demo/failure")
  if [[ "$status" != 500 ]]; then
    echo "Expected a 500 response, received $status" >&2
    exit 1
  fi
  sleep 1
done
