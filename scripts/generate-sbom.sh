#!/usr/bin/env bash
# Generates a CycloneDX 1.5 SBOM for the PHP API from composer.lock.
# Usage: scripts/generate-sbom.sh <version> > sbom.cdx.json
set -euo pipefail

version="${1:-0.0.0}"

jq --arg version "${version}" '
  {
    bomFormat: "CycloneDX",
    specVersion: "1.5",
    version: 1,
    metadata: {
      component: {
        type: "application",
        name: "php-api",
        version: $version,
        licenses: [{ license: { id: "MIT" } }]
      }
    },
    components: (
      [ (.packages // [])[], (."packages-dev" // [])[] ]
      | map({
          type: "library",
          name: .name,
          version: (.version | ltrimstr("v")),
          purl: ("pkg:composer/" + .name + "@" + (.version | ltrimstr("v"))),
          licenses: ((.license // []) | map({ license: { id: . } }))
        })
    )
  }
' composer.lock
