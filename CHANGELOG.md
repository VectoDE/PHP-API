# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).
Releases are automated with Release Please from Conventional Commits; merging
the generated release pull request creates the tag and GitHub Release with
release notes and a source artifact (`php-api-<version>.tar.gz` plus
`SHA256SUMS.txt`).

## [2.0.0](https://github.com/VectoDE/PHP-API/compare/1.0.0...2.0.0) (2026-12-28)


### Bug Fixes

* **security:** remove insecure JWT_SECRET fallback ([#11](https://github.com/VectoDE/PHP-API/issues/11)) ([f007546](https://github.com/VectoDE/PHP-API/commit/f007546b348d496d1beac78d287535e34ae220b5))


### Documentation

* add SECURITY, CONTRIBUTING, Code of Conduct and templates ([#12](https://github.com/VectoDE/PHP-API/issues/12)) ([3d35be1](https://github.com/VectoDE/PHP-API/commit/3d35be1cc6641cbeee3918ba636e9de69b0e2d6b))
* use neutral GitHub App wording ([#20](https://github.com/VectoDE/PHP-API/issues/20)) ([d2a4f05](https://github.com/VectoDE/PHP-API/commit/d2a4f0590bf32d4030513987ef34fb8256501168))
* use neutral GitHub App wording ([#21](https://github.com/VectoDE/PHP-API/issues/21)) ([f2fb5b9](https://github.com/VectoDE/PHP-API/commit/f2fb5b9875b714af78d3f5a3983e123f2847373e))


### Build System

* **deps:** bump firebase/php-jwt ([#24](https://github.com/VectoDE/PHP-API/issues/24)) ([32954e4](https://github.com/VectoDE/PHP-API/commit/32954e47d224fe37885caa3cd8cb215ea1d38202))
* **deps:** bump github/codeql-action/upload-sarif ([#10](https://github.com/VectoDE/PHP-API/issues/10)) ([58f57b0](https://github.com/VectoDE/PHP-API/commit/58f57b0133ef5838566f9761f7955d3a98669815))
* **deps:** bump the github-actions group across 1 directory with 3 updates ([#28](https://github.com/VectoDE/PHP-API/issues/28)) ([54187bd](https://github.com/VectoDE/PHP-API/commit/54187bda72fb79f55abfe5e0df571bf9f9fb64a6))
* **release:** Provenance, SBOM und Pruefsummen fuer Release-Artefakte ([#27](https://github.com/VectoDE/PHP-API/issues/27)) ([a1384c2](https://github.com/VectoDE/PHP-API/commit/a1384c28df70c14248d853409fc17c66d4c7398c))


### Continuous Integration

* activate branch cleanup workflow with dry-run ([#22](https://github.com/VectoDE/PHP-API/issues/22)) ([4bb881a](https://github.com/VectoDE/PHP-API/commit/4bb881aeae804471d592396d285bd031bb73b740))
* configure Release Please and changelog ([#14](https://github.com/VectoDE/PHP-API/issues/14)) ([68c1524](https://github.com/VectoDE/PHP-API/commit/68c1524da0d08afeea6f5142fab86231c199761a))
* PHP-CI mit Lint, composer validate und Smoke-Test ([#4](https://github.com/VectoDE/PHP-API/issues/4)) ([b5bd276](https://github.com/VectoDE/PHP-API/commit/b5bd276b51c2ad0fd274453836a40c3f60de62c6))
* Semgrep-Scan für PHP mit SARIF-Upload ([#9](https://github.com/VectoDE/PHP-API/issues/9)) ([fef2d6c](https://github.com/VectoDE/PHP-API/commit/fef2d6c356037e4e806bb401ae4e7a3f83577772))
* stage guard/branch-cleanup workflows (owner activation) ([#19](https://github.com/VectoDE/PHP-API/issues/19)) ([af155e0](https://github.com/VectoDE/PHP-API/commit/af155e0be9bb4631118006966762a7f82e3ac373))


### Tests

* cover AuthMiddleware in smoke test ([#13](https://github.com/VectoDE/PHP-API/issues/13)) ([e0156dd](https://github.com/VectoDE/PHP-API/commit/e0156dd1c5c326781e011bf6d873cdf152e16812))

## 1.0.0 (2025-10-24)

### Features

- Authentication with users CRUD (#1)
- RBAC and project management modules (#2)
