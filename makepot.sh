#!/usr/bin/env bash
# Regenerate languages/flexa-unsubscribe.pot.
#
# Only shipped directories are scanned. apps/ is the TypeScript source of the
# admin app and make-pot's JS extractor cannot parse TS, but the compiled bundle
# in assets/dist is plain JS and carries the same strings, so the admin strings
# come from there. docs-site/ and docs/ are dev-only (see .distignore).
#
# libraries/ holds the bundled Deactivation Intelligence SDK. Its strings were
# rebranded to this plugin's text domain, so the deactivation survey has to be
# translatable like the rest of the admin; leave it out and that modal ships in
# English only.
#
# The memory bump is not optional: assets/dist/admin/js/main.js is ~900 KB and
# the JS parser exhausts wp-cli's default 256M on it, which kills the run.
set -euo pipefail

PLUGIN_SLUG="flexa-unsubscribe"
ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
POT_FILE="languages/${PLUGIN_SLUG}.pot"

cd "${ROOT_DIR}"

WP_BIN="$(command -v wp)" || { echo "wp-cli is required" >&2; exit 1; }

mkdir -p "$(dirname "${POT_FILE}")"

php -d memory_limit=1G "${WP_BIN}" i18n make-pot . "${POT_FILE}" \
    --domain="${PLUGIN_SLUG}" --slug="${PLUGIN_SLUG}" \
    --include="flexa-unsubscribe.php,includes,templates,assets,public,libraries" \
    --skip-audit

COUNT="$(grep -c '^msgid ' "${POT_FILE}")"
echo "Wrote ${POT_FILE} ($((COUNT - 1)) strings)"
