# Release automation

Releases follow [Semantic Versioning](https://semver.org/spec/v2.0.0.html) and are automated with [Release Please](https://github.com/googleapis/release-please) from Conventional Commits:

1. Every push to `main` runs the Release Please workflow.
2. It opens/updates a release pull request with the next version and `CHANGELOG.md` entries.
3. Merging that pull request creates the tag (no `v` prefix, continuing `1.0.0`) and the GitHub Release with release notes.
4. The artifact job attaches `php-api-<version>.tar.gz` (source archive of the tag) and `SHA256SUMS.txt` to the release.

Configuration lives in `release-please-config.json` and `.release-please-manifest.json` (current version `1.0.0`).

## One-time setup still required (owner)

The current GitHub App integration currently cannot write workflow files (`403 Resource not accessible by integration` when pushing `.github/workflows/release-please.yml`). Until the app is granted the **Workflows** permission (or the file is added manually), release automation is configured but not active. Add the following file as `.github/workflows/release-please.yml`:

```yaml
name: Release Please

on:
  push:
    branches: [main]

permissions:
  contents: read

concurrency:
  group: release-please-${{ github.ref }}
  cancel-in-progress: false

jobs:
  release-please:
    name: Release Please
    runs-on: ubuntu-latest
    timeout-minutes: 10
    permissions:
      contents: write
      pull-requests: write
    outputs:
      releases_created: ${{ steps.release.outputs.releases_created }}
      tag_name: ${{ steps.release.outputs.tag_name }}
    steps:
      - name: Run Release Please
        id: release
        uses: googleapis/release-please-action@668c1de704f17c706ec89857d41bc761a4835d9a # v5.0.2
        with:
          config-file: release-please-config.json
          manifest-file: .release-please-manifest.json

  release-artifact:
    name: Upload release artifact
    needs: release-please
    if: ${{ needs.release-please.outputs.releases_created == 'true' }}
    runs-on: ubuntu-latest
    timeout-minutes: 10
    permissions:
      contents: write
    steps:
      - name: Checkout release tag
        uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1
        with:
          ref: ${{ needs.release-please.outputs.tag_name }}
          persist-credentials: false

      - name: Build source artifact and checksums
        env:
          TAG_NAME: ${{ needs.release-please.outputs.tag_name }}
        run: |
          set -euo pipefail
          artifact="php-api-${TAG_NAME}.tar.gz"
          git archive --format=tar.gz --prefix="php-api-${TAG_NAME}/" -o "${artifact}" HEAD
          sha256sum "${artifact}" > SHA256SUMS.txt

      - name: Upload artifact to the GitHub Release
        env:
          GH_TOKEN: ${{ github.token }}
          TAG_NAME: ${{ needs.release-please.outputs.tag_name }}
        run: gh release upload "${TAG_NAME}" "php-api-${TAG_NAME}.tar.gz" SHA256SUMS.txt --clobber
```

The next release is forced to `2.0.0` via a `Release-As: 2.0.0` footer on the setup commit, because removing the insecure `JWT_SECRET` fallback (#11) is a breaking change: deployments without their own `JWT_SECRET` no longer start.
