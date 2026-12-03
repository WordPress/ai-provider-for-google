=== AI Provider for Google ===
Contributors:      wordpressdotorg
Tags:              ai, google, gemini, artificial-intelligence, connector
Requires at least: 7.0
Tested up to:      7.2
Stable tag:        1.3.1
Requires PHP:      7.4
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Google AI (Gemini) provider for the PHP AI Client SDK.

== Description ==

This plugin provides Google AI (Gemini) integration for the PHP AI Client SDK. It enables WordPress sites to use Google's Gemini models for text generation, image generation, text to speech, embedding generation, and other AI capabilities.

**Features:**

* Text generation with Gemini models
* Image generation with Imagen models
* Embedding generation with any embedding-capable Google model, including multimodal embeddings from images, audio, video, and PDF documents
* Text to Speech conversion with Gemini models
* Function calling support
* Automatic provider registration

Available models are dynamically discovered from the Google AI API, including Gemini models for text generation, Imagen models for image generation, and embedding models for embedding generation.

**Requirements:**

* PHP 7.4 or higher
* WordPress 7.0 or higher
* Google Gemini API key

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/ai-provider-for-google/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Configure your Google API key via the `GOOGLE_API_KEY` environment variable or constant

== Frequently Asked Questions ==

= How do I get a Google API key? =

Visit the [Google AI Studio](https://aistudio.google.com/) to create an API key for the Gemini API.

= Does this plugin work without the PHP AI Client? =

No, this plugin requires the PHP AI Client plugin to be installed and activated. It provides the Google-specific implementation that the PHP AI Client uses.

== Changelog ==

= 1.3.1 - 2026-12-04 =

**Changed**

- Bump WordPress tested-up-to version 7.2 ([#59](https://github.com/WordPress/ai-provider-for-google/pull/59)).
- Bump WordPress minimum supported version to 7.0 ([#59](https://github.com/WordPress/ai-provider-for-google/pull/59)).

**Fixed**

- Handle Gemini candidates without generated content and map newer finish reasons without failing ([#57](https://github.com/WordPress/ai-provider-for-google/pull/57)).

= 1.3.0 - 2026-11-17 =

**Added**

- Added support for embedding generation ([#30](https://github.com/WordPress/ai-provider-for-google/pull/30)).

= 1.2.1 - 2026-10-27 =

**Changed**

* Hardened response file handling by validating and explicitly encoding all model-supplied file data (URLs, MIME types, base64 payloads, including TTS audio) before `File` construction, with clearer indexed `ResponseException` errors and expanded test coverage ([#55](https://github.com/WordPress/ai-provider-for-google/pull/55)).

**Fixed**

* Google tool-calling compatibility by switching function declarations to `parametersJsonSchema`, normalizing schema maps/empty schemas to JSON objects, filtering unsupported declaration fields (e.g., `annotations`), and preserving Gemini function call IDs across continuation requests ([#51](https://github.com/WordPress/ai-provider-for-google/pull/51)).

**Developer**

* Excluded `tests/` and `phpunit.xml.dist` from Composer package archives by adding `export-ignore` rules to `.gitattributes`, so these development/testing files are no longer shipped in consumers’ `vendor/` directories ([#48](https://github.com/WordPress/ai-provider-for-google/pull/48)).
* Added unit tests for `GoogleTextToSpeechConversionModel`, covering request preparation, prompt parsing, audio/WAV response handling, and authentication behavior ([#49](https://github.com/WordPress/ai-provider-for-google/pull/49)).
* Added security issue reporting guidance to `SECURITY.md`, including responsible disclosure instructions and a link to the official WordPress HackerOne program for submitting security concerns ([#52](https://github.com/WordPress/ai-provider-for-google/pull/52)).
* Added a `.github/CODEOWNERS` global fallback entry assigning ownership of all files to `@WordPress/ai-provider-for-google-maintainers` when no more specific rule matches ([#53](https://github.com/WordPress/ai-provider-for-google/pull/53)).
* Added maintainer and contribution documentation by introducing `CONTRIBUTING.md` and updating `README.md` with current maintainer contacts ([#54](https://github.com/WordPress/ai-provider-for-google/pull/54)).

= 1.2.0 - 2026-09-21 =

**Added**

* Support for text to speech conversion ([#31](https://github.com/WordPress/ai-provider-for-google/pull/31)).
* WordPress Playground preview blueprint that installs and activates the AI plugin and Google provider, enables AI and image generation/editing settings, logs in automatically, opens the Connectors screen, and configures Playground networking for provider requests after credentials are set ([#43](https://github.com/WordPress/ai-provider-for-google/pull/43)).

**Changed**

* Updated the supported development baseline to PHP AI Client 1.3.1 and added automated compatibility testing across PHP 7.4–8.4 with the lowest and latest supported dependencies ([#40](https://github.com/WordPress/ai-provider-for-google/pull/40)).

**Fixed**

* Google thought signature round-tripping and thought token usage compatibility for tool-calling requests ([#26](https://github.com/WordPress/ai-provider-for-google/pull/26)).
* Gemini tool-calling by preserving `thoughtSignature` values across turns so function calls remain valid in multi-step conversations ([#36](https://github.com/WordPress/ai-provider-for-google/pull/36)).
* Gemini usage parsing to use Google’s authoritative `totalTokenCount` when available, ensuring prompt tokens are included in reported totals while keeping a backward-compatible fallback for older responses ([#44](https://github.com/WordPress/ai-provider-for-google/pull/44)).

Older changelog entries can be found in the [CHANGELOG.md](https://github.com/WordPress/ai-provider-for-google/blob/trunk/CHANGELOG.md) file.

== Upgrade Notice ==

= 1.3.1 =
This version bumps the WordPress minimum supported version from 6.9 to 7.0.