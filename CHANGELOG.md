# Changelog

All notable changes to this project will be documented in this file.  The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased] - TBD

## [1.3.1] - 2026-12-04
**Note: This version bumps the WordPress minimum supported version from 6.9 to 7.0.**

### Changed
- Bump WordPress tested-up-to version 7.2 ([#59](https://github.com/WordPress/ai-provider-for-google/pull/59)).
- Bump WordPress minimum supported version to 7.0 ([#59](https://github.com/WordPress/ai-provider-for-google/pull/59)).

### Fixed
- Handle Gemini candidates without generated content and map newer finish reasons without failing ([#57](https://github.com/WordPress/ai-provider-for-google/pull/57)).

### Developer
- Add Dependabot config and dependency review and Plugin Check workflows ([#60](https://github.com/WordPress/ai-provider-for-google/pull/60)).
- Bump `actions/checkout` from 5.0.1 to 7.0.1 ([#62](https://github.com/WordPress/ai-provider-for-google/pull/62)).
- Bump `actions/github-script` from 7.0.1 to 9.0.0 ([#62](https://github.com/WordPress/ai-provider-for-google/pull/62)).
- Bump `shivammathur/setup-php` from 2.37.2 to 2.40.0 ([#62](https://github.com/WordPress/ai-provider-for-google/pull/62)).

## [1.3.0] - 2026-11-17
### Added
- Added support for embedding generation ([#30](https://github.com/WordPress/ai-provider-for-google/pull/30)).

## [1.2.1] - 2026-10-27
### Changed
- Hardened response file handling by validating and explicitly encoding all model-supplied file data (URLs, MIME types, base64 payloads, including TTS audio) before `File` construction, with clearer indexed `ResponseException` errors and expanded test coverage ([#55](https://github.com/WordPress/ai-provider-for-google/pull/55)).

### Fixed
- Google tool-calling compatibility by switching function declarations to `parametersJsonSchema`, normalizing schema maps/empty schemas to JSON objects, filtering unsupported declaration fields (e.g., `annotations`), and preserving Gemini function call IDs across continuation requests ([#51](https://github.com/WordPress/ai-provider-for-google/pull/51)).

### Developer
- Excluded `tests/` and `phpunit.xml.dist` from Composer package archives by adding `export-ignore` rules to `.gitattributes`, so these development/testing files are no longer shipped in consumers’ `vendor/` directories ([#48](https://github.com/WordPress/ai-provider-for-google/pull/48)).
- Added unit tests for `GoogleTextToSpeechConversionModel`, covering request preparation, prompt parsing, audio/WAV response handling, and authentication behavior ([#49](https://github.com/WordPress/ai-provider-for-google/pull/49)).
- Added security issue reporting guidance to `SECURITY.md`, including responsible disclosure instructions and a link to the official WordPress HackerOne program for submitting security concerns ([#52](https://github.com/WordPress/ai-provider-for-google/pull/52)).
- Added a `.github/CODEOWNERS` global fallback entry assigning ownership of all files to `@WordPress/ai-provider-for-google-maintainers` when no more specific rule matches ([#53](https://github.com/WordPress/ai-provider-for-google/pull/53)).
- Added maintainer and contribution documentation by introducing `CONTRIBUTING.md` and updating `README.md` with current maintainer contacts ([#54](https://github.com/WordPress/ai-provider-for-google/pull/54)).

## [1.2.0] - 2026-09-21
### Added
- Support for text to speech conversion ([#31](https://github.com/WordPress/ai-provider-for-google/pull/31)).
- WordPress Playground preview blueprint that installs and activates the AI plugin and Google provider, enables AI and image generation/editing settings, logs in automatically, opens the Connectors screen, and configures Playground networking for provider requests after credentials are set ([#43](https://github.com/WordPress/ai-provider-for-google/pull/43)).

### Changed
- Updated the supported development baseline to PHP AI Client 1.3.1 and added automated compatibility testing across PHP 7.4–8.4 with the lowest and latest supported dependencies ([#40](https://github.com/WordPress/ai-provider-for-google/pull/40)).

### Fixed
- Google thought signature round-tripping and thought token usage compatibility for tool-calling requests ([#26](https://github.com/WordPress/ai-provider-for-google/pull/26)).
- Gemini tool-calling by preserving `thoughtSignature` values across turns so function calls remain valid in multi-step conversations ([#36](https://github.com/WordPress/ai-provider-for-google/pull/36)).
- Gemini usage parsing to use Google’s authoritative `totalTokenCount` when available, ensuring prompt tokens are included in reported totals while keeping a backward-compatible fallback for older responses ([#44](https://github.com/WordPress/ai-provider-for-google/pull/44)).

## [1.1.1] - 2026-08-17

### Changed
- Bumped WordPress tested-up-to version 7.1 ([#39](https://github.com/WordPress/ai-provider-for-google/pull/39)).

### Fixed
- Prevented PHP warning and error-log spam when processing base64-encoded images returned by Google AI ([#29](https://github.com/WordPress/ai-provider-for-google/pull/29)).

## [1.1.0] - 2026-05-13
### Added
- Add support for aspect ratios with Gemini (multimodal) image generation ([#13](https://github.com/WordPress/ai-provider-for-google/pull/13)).
- Add a provider logo to the metadata if the ai client version > 1.3.0 ([#20](https://github.com/WordPress/ai-provider-for-google/pull/20)).

### Removed
- Remove `additionalProperties` from the JSON response schema ([#18](https://github.com/WordPress/ai-provider-for-google/pull/18)).

### Fixed
- Fix text and image multimodal support so that it properly works regardless of capability chosen ([#14](https://github.com/WordPress/ai-provider-for-google/pull/14)).

## [1.0.3] - 2026-03-15
### Fixed
- Fix critical bug that prevent use of Gemini image models because of lacking file type support annotation.

## [1.0.2] - 2026-03-04
### Added
- Add plugin directory assets by @shaunandrews in https://github.com/WordPress/ai-provider-for-google/pull/7
- Add provider description by @felixarntz in https://github.com/WordPress/ai-provider-for-google/pull/12

### Changed
- Update tags in readme.txt by @jeffpaul in https://github.com/WordPress/ai-provider-for-google/pull/9

### Fixed
- Fix missing input and output modality combinations, fixing usage of Nano Banana (among other problems) by @felixarntz in https://github.com/WordPress/ai-provider-for-google/pull/11

## [1.0.1] - 2026-02-23
### Added
- Initial release of the plugin
- Support for Gemini text and image generation models
- Support for Imagen image generation models
- Function calling support

## [1.0.0] - 2026-02-11
### Added
- Initial release of the Composer package

[Unreleased]: https://github.com/WordPress/ai-provider-for-google/compare/1.3.1...HEAD
[1.3.1]: https://github.com/WordPress/ai-provider-for-google/compare/1.3.0...1.3.1
[1.3.0]: https://github.com/WordPress/ai-provider-for-google/compare/1.2.1...1.3.0
[1.2.1]: https://github.com/WordPress/ai-provider-for-google/compare/1.2.0...1.2.1
[1.2.0]: https://github.com/WordPress/ai-provider-for-google/compare/1.1.1...1.2.0
[1.1.1]: https://github.com/WordPress/ai-provider-for-google/compare/1.1.0...1.1.1
[1.1.0]: https://github.com/WordPress/ai-provider-for-google/compare/1.0.3...1.1.0
[1.0.3]: https://github.com/WordPress/ai-provider-for-google/compare/1.0.2...1.0.3
[1.0.2]: https://github.com/WordPress/ai-provider-for-google/compare/1.0.1...1.0.2
[1.0.1]: https://github.com/WordPress/ai-provider-for-google/compare/1.0.0...1.0.1
[1.0.0]: https://github.com/WordPress/ai-provider-for-google/tree/1.0.0