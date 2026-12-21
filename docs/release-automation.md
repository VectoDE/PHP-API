# Release automation

Releases follow [Semantic Versioning](https://semver.org/spec/v2.0.0.html) and are automated with [Release Please](https://github.com/googleapis/release-please) from Conventional Commits:

1. Every push to `main` runs the Release Please workflow (`.github/workflows/release-please.yml`).
2. It opens/updates a release pull request with the next version and `CHANGELOG.md` entries.
3. Merging that pull request creates the tag (no `v` prefix, continuing `1.0.0`) and the GitHub Release with release notes.
4. The artifact job attaches `php-api-<version>.tar.gz` (source archive of the tag), `sbom.cdx.json` and `SHA256SUMS.txt` to the release, and attests build provenance for the artifact and the SBOM.

Configuration lives in `release-please-config.json` and `.release-please-manifest.json` (current version `1.0.0`).

## Verifying a release

```bash
gh release download <version> -R VectoDE/PHP-API
sha256sum -c SHA256SUMS.txt
gh attestation verify php-api-<version>.tar.gz -R VectoDE/PHP-API
gh attestation verify sbom.cdx.json -R VectoDE/PHP-API
```

`sbom.cdx.json` is a CycloneDX 1.5 document generated from `composer.lock` by `scripts/generate-sbom.sh`; it lists the runtime and development Composer packages with purl and license.

## Tag signing

Release Please creates lightweight, unsigned tags. The account has an SSH signing key registered on GitHub, so a tag can be signed manually with `git tag -s <version>` (SSH signing is configured locally). The release workflow itself has no access to a private signing key, so an automated release tag stays unsigned. A verified tag therefore requires creating and pushing the signed tag manually before publishing the release.

## Still open from the setup checklist

The remaining repository settings (Scorecard workflow, ruleset for `main`, secret scanning) are tracked in issue #16. The next release is forced to `2.0.0` via a `Release-As: 2.0.0` footer on the setup commit, because removing the insecure `JWT_SECRET` fallback (#11) is a breaking change: deployments without their own `JWT_SECRET` no longer start.
