#!/usr/bin/env bash
# Flip redesign live flags independently (local or via SSH on prod after theme deploy).
# Usage:
#   ./scripts/redesign-live.sh status
#   ./scripts/redesign-live.sh enable home|portfolio|posts|all
#   ./scripts/redesign-live.sh disable home|portfolio|posts|all
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

ACTION="${1:-status}"
TARGET="${2:-all}"

wp neamob redesign "$ACTION" "$TARGET"
