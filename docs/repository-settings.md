# Repository settings (owner checklist)

Most repository configuration lives in files (CI, Semgrep, Dependabot, templates, `SECURITY.md`, `CONTRIBUTING.md`, `CODE_OF_CONDUCT.md`, `LICENSE`, `CHANGELOG.md`, Release Please config). The settings below can only be changed by the repository owner in GitHub Settings; the current GitHub App integration has no tool for them and cannot write workflow files (`403 Resource not accessible by integration`).

## Branch protection / ruleset for `main`

Recommended ruleset (Settings → Rules → Rulesets):

- Require a pull request before merging; require conversation resolution.
- Require status checks to pass: `PHP 8.1`, `PHP 8.3`, `PHP 8.4` (CI), `Semgrep OSS (PHP)`, CodeQL, SonarCloud.
- Require branches to be up to date before merging.
- Block force pushes and branch deletion; require linear history (squash merges).
- Required approvals: `1` with CODEOWNERS review once a second maintainer exists; while this is a solo project, `0` approvals avoids self-review deadlock (`.github/CODEOWNERS` is already in place).
- Enable secret scanning + push protection, Dependabot alerts/security updates, and private vulnerability reporting (Settings → Code security).

## Workflow files still to add manually

1. `.github/workflows/release-please.yml` – exact content in [release-automation.md](release-automation.md). Activates automated SemVer releases (next: `2.0.0`).
2. `.github/workflows/scorecard.yml` – OpenSSF Scorecard (issue #7), publishes results so the README badge shows a score:

```yaml
name: Scorecard supply-chain security

on:
  branch_protection_rule:
  schedule:
    - cron: '15 14 * * 0'
  push:
    branches: ['main']

concurrency:
  group: ${{ github.workflow }}-${{ github.ref }}
  cancel-in-progress: true

permissions: {}
cache-mode: none

jobs:
  analysis:
    name: Scorecard analysis
    runs-on: ubuntu-latest
    if: ${{ github.event.repository.default_branch == github.ref_name }}
    permissions:
      security-events: write
      id-token: write
    steps:
      - name: Checkout code
        uses: actions/checkout@3d3c42e5aac5ba805825da76410c181273ba90b1 # v7.0.1
        with:
          persist-credentials: false

      - name: Run analysis
        uses: ossf/scorecard-action@23f22cd43608bae7a1f1fa2603d7314dee9538a5 # v2.6.0
        with:
          results_file: results.sarif
          results_format: sarif
          publish_results: true
          fail_on_publish_error: true

      - name: Upload artifact
        if: ${{ always() }}
        uses: actions/upload-artifact@cf430e030ddbb5b0abf93d22962f4752f3646cd9 # v7.0.2
        with:
          name: SARIF file
          path: results.sarif
          retention-days: 5

      - name: Upload to code scanning
        if: ${{ always() }}
        uses: github/codeql-action/upload-sarif@1bd86f2fdb4b86187fa4059f16f31a3202acc9ea # v4.39.4
        with:
          sarif_file: results.sarif
```

3. CI PHP matrix: extend `.github/workflows/ci.yml` matrix from `['8.1', '8.3', '8.4']` to `['8.1', '8.2', '8.3', '8.4', '8.5']` to cover every supported PHP version. Dropping end-of-life PHP 8.1 later also requires raising `php` in `composer.json` and regenerating `composer.lock`.
