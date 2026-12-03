# AI Provider for Google

![AI Provider for Google](https://github.com/WordPress/ai-provider-for-google/blob/trunk/.wordpress-org/banner-1544x500.png)

![Required PHP Version](https://img.shields.io/wordpress/plugin/required-php/ai-provider-for-google?label=Requires%20PHP) ![Required WordPress Version](https://img.shields.io/wordpress/plugin/wp-version/ai-provider-for-google?label=Requires%20WordPress) ![WordPress Tested Up To](https://img.shields.io/wordpress/plugin/tested/ai-provider-for-google?label=WordPress) [![GPL-2.0-or-later License](https://img.shields.io/github/license/wordpress/ai-provider-for-google.svg?label=License)](https://github.com/WordPress/ai-provider-for-google/blob/trunk/LICENSE)

![WordPress.org Rating](https://img.shields.io/wordpress/plugin/rating/ai-provider-for-google?label=WP.org%20Rating) ![WordPress Plugin Downloads](https://img.shields.io/wordpress/plugin/dt/ai-provider-for-google?label=WP.org%20Downloads) ![WordPress Plugin Active Installs](https://img.shields.io/wordpress/plugin/installs/ai-provider-for-google?label=WP.org%20Active%20Installs) [![WordPress Playground Demo](https://img.shields.io/wordpress/plugin/v/ai-provider-for-google?logo=wordpress&logoColor=FFFFFF&label=Live%20Demo&labelColor=3858E9&color=3858E9)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/WordPress/ai-provider-for-google/trunk/.wordpress-org/blueprints/blueprint.json)

[![PHPUnit](https://github.com/WordPress/ai-provider-for-google/actions/workflows/phpunit.yml/badge.svg)](https://github.com/WordPress/ai-provider-for-google/actions/workflows/phpunit.yml) [![Plugin Check](https://github.com/WordPress/ai-provider-for-google/actions/workflows/plugin-check.yml/badge.svg)](https://github.com/WordPress/ai-provider-for-google/actions/workflows/plugin-check.yml) [![Dependency Review](https://github.com/WordPress/ai-provider-for-google/actions/workflows/dependency-review.yml/badge.svg)](https://github.com/WordPress/ai-provider-for-google/actions/workflows/dependency-review.yml)

> A Google AI (Gemini) provider for the [PHP AI Client](https://github.com/WordPress/php-ai-client) SDK. Works as both a Composer package and a WordPress plugin.

## Requirements

- PHP 7.4 or higher
- WordPress 7.0 or higher
- Google Gemini API key

## Installation

### As a Composer Package

```bash
composer require wordpress/ai-provider-for-google
```

### As a WordPress Plugin

1. Download the plugin files
2. Upload to `/wp-content/plugins/ai-provider-for-google/`
3. Ensure the PHP AI Client plugin is installed and activated
4. Activate the plugin through the WordPress admin

## Usage

### With WordPress

The provider automatically registers itself with the PHP AI Client on the `init` hook. Simply ensure both plugins are active and configure your API key:

```php
// Set your Google API key (or use the GOOGLE_API_KEY environment variable)
putenv('GOOGLE_API_KEY=your-api-key');

// Use the provider
$result = AiClient::prompt('Hello, world!')
    ->usingProvider('google')
    ->generateTextResult();
```

### As a Standalone Package

```php
use WordPress\AiClient\AiClient;
use WordPress\GoogleAiProvider\Provider\GoogleProvider;

// Register the provider
$registry = AiClient::defaultRegistry();
$registry->registerProvider(GoogleProvider::class);

// Set your API key
putenv('GOOGLE_API_KEY=your-api-key');

// Generate text
$result = AiClient::prompt('Explain quantum computing')
    ->usingProvider('google')
    ->generateTextResult();

echo $result->toText();
```

### Generating Embeddings

Embedding generation always requires you to name a model. Vectors are only comparable to other
vectors produced by the same model, so a stored corpus is permanently tied to the model that created
it — letting the library pick could silently invalidate embeddings you already saved.

```php
use WordPress\AiClient\AiClient;
use WordPress\GoogleAiProvider\Provider\GoogleProvider;

// Generate a single embedding.
$embedding = AiClient::input('PHP powers a large part of the web.')
    ->usingModel(GoogleProvider::model('gemini-embedding-001'))
    ->generateEmbedding();

$values = $embedding->getValues();

// Generate embeddings for multiple inputs in a single batch.
$embeddings = AiClient::input([
        'PHP powers a large part of the web.',
        'WordPress makes publishing accessible.',
    ])
    ->usingModel(GoogleProvider::model('gemini-embedding-001'))
    ->generateEmbeddings();

// Request a specific number of output dimensions.
$embedding = AiClient::input('PHP powers a large part of the web.')
    ->usingModel(GoogleProvider::model('gemini-embedding-001'))
    ->usingDimensions(512)
    ->generateEmbedding();
```

#### Multimodal Embeddings

The `gemini-embedding-2` model embeds images, audio, video and PDF documents in addition to text,
mapping every modality into the same vector space. That means a text embedding can be compared
directly against an image embedding, which is what makes cross-modal search possible.

```php
use WordPress\AiClient\Files\DTO\File;

// Embed an image. Remote URLs, such as WordPress attachment URLs, are passed through directly.
$embedding = AiClient::input(new File(wp_get_attachment_url($attachment_id)))
    ->usingModel(GoogleProvider::model('gemini-embedding-2'))
    ->generateEmbedding();

// Embed a local file instead. The file is read and sent inline as base64 data.
$embedding = AiClient::input(new File(get_attached_file($attachment_id)))
    ->usingModel(GoogleProvider::model('gemini-embedding-2'))
    ->generateEmbedding();

// Text and media can be mixed in a single batch. One embedding is returned per input, in order.
$embeddings = AiClient::input([
        'A golden retriever running on a beach.',
        new File('https://example.com/dog-on-beach.jpg'),
        new File('https://example.com/clip.mp4'),
    ])
    ->usingModel(GoogleProvider::model('gemini-embedding-2'))
    ->generateEmbeddings();
```

Remote URLs are fetched by Google, not by your server, so they must be publicly reachable. URLs on
a localhost, staging or password-protected site, or behind a login, will fail. In those cases, pass
a local file path (such as the result of `get_attached_file()`) or a base64 data URI instead, so the
file contents are sent inline with the request. Google limits remote URLs to 15 MB per file and
inline data to 100 MB per request (50 MB for PDFs); see Google's
[file input methods](https://ai.google.dev/gemini-api/docs/file-input-methods) documentation.

Input modalities are advertised per model, so the model you name is matched against the inputs you
provide. Passing an image to a text-only model such as `gemini-embedding-001` is rejected. On PHP AI
Client versions that validate the named model, this happens locally before any request is sent, with
a message naming the unsupported option:

```
Model "gemini-embedding-001" from provider "google" cannot fulfill this embedding request.
Unsupported options: inputModalities ([image]).
```

Supported input per model:

| Model | Text | Image | Audio | Video | PDF |
| --- | --- | --- | --- | --- | --- |
| `gemini-embedding-2` | Yes | Yes | Yes | Yes | Yes |
| `gemini-embedding-001` | Yes | No | No | No | No |

A few Google-specific notes:

* Each input produces its own embedding. Combining several parts into a single fused vector is not
  currently expressible through the PHP AI Client.
* `taskType` is honored by `gemini-embedding-001` but ignored by `gemini-embedding-2`; for the latter,
  describe the task in the input text instead.
* `gemini-embedding-2` normalizes truncated dimension vectors automatically, while
  `gemini-embedding-001` requires callers to renormalize them.
* `gemini-embedding-2` reports token usage on the embedding result; `gemini-embedding-001` does not,
  and reports zero.

## Supported Models

Available models are dynamically discovered from the Google AI API. This includes Gemini models for text generation (with multimodal input support), Imagen models for image generation, embedding models (such as `gemini-embedding-2` for multimodal embeddings and `gemini-embedding-001` for text-only embeddings), and Text to Speech generation. See the [Google AI documentation](https://ai.google.dev/gemini-api/docs/models) for the full list of available models.

## Configuration

The provider uses the `GOOGLE_API_KEY` environment variable for authentication. You can set this in your environment or via PHP:

```php
putenv('GOOGLE_API_KEY=your-api-key');
```

### Maintainers

Maintainers for this repo are [David Stone (@superdav42)](https://github.com/superdav42), [Felix Arntz (@felixarntz)](https://github.com/felixarntz), [Jason Adams (@JasonTheAdams)](https://github.com/JasonTheAdams), [Jeffrey Paul (@jeffpaul)](https://github.com/jeffpaul), and [Lauri Saarni (@saarnilauri)](https://github.com/saarnilauri); all can be reached using the [@WordPress/ai-provider-for-google-maintainers](https://github.com/orgs/WordPress/teams/ai-provider-for-google-maintainers) team.