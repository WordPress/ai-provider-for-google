<?php

declare(strict_types=1);

namespace WordPress\GoogleAiProvider\Provider;

use WordPress\AiClient\AiClient;
use WordPress\AiClient\Common\Exception\RuntimeException;
use WordPress\AiClient\Providers\ApiBasedImplementation\AbstractApiProvider;
use WordPress\AiClient\Providers\ApiBasedImplementation\ListModelsApiBasedProviderAvailability;
use WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface;
use WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface;
use WordPress\AiClient\Providers\DTO\ProviderMetadata;
use WordPress\AiClient\Providers\Enums\ProviderTypeEnum;
use WordPress\AiClient\Providers\Http\Enums\RequestAuthenticationMethod;
use WordPress\AiClient\Providers\Models\Contracts\ModelInterface;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\AiClient\Providers\Models\EmbeddingGeneration\Contracts\EmbeddingGenerationModelInterface;
use WordPress\GoogleAiProvider\Metadata\GoogleModelMetadataDirectory;
use WordPress\GoogleAiProvider\Models\GoogleEmbeddingGenerationModel;
use WordPress\GoogleAiProvider\Models\GoogleImageGenerationModel;
use WordPress\GoogleAiProvider\Models\GoogleTextAndImageGenerationModel;
use WordPress\GoogleAiProvider\Models\GoogleTextGenerationModel;
use WordPress\GoogleAiProvider\Models\GoogleTextToSpeechConversionModel;

/**
 * Class for the Google provider.
 *
 * @since 1.0.0
 */
class GoogleProvider extends AbstractApiProvider
{
    /**
     * Models that Google has retired for new users, mapped to their replacements.
     *
     * Google's models endpoint can keep listing a retired model even though requests to it fail with a 404
     * ("no longer available to new users"). These models are hidden from the discovered model list and any
     * request that still references one (e.g. a saved preference) is transparently sent to the replacement.
     *
     * @since 1.3.2
     *
     * @var array<string, string>
     */
    private const RETIRED_MODEL_REPLACEMENTS = [
        'gemini-4-argon' => 'gemini-4-carbon',
    ];

    /**
     * Checks whether a model ID has been retired by Google.
     *
     * @since 1.3.2
     *
     * @param string $modelId The model ID, with or without the `models/` prefix.
     * @return bool True if the model is retired, false otherwise.
     */
    public static function isRetiredModel(string $modelId): bool
    {
        return isset(self::RETIRED_MODEL_REPLACEMENTS[self::stripModelPrefix($modelId)]);
    }

    /**
     * Resolves a model ID to one that is currently available, replacing retired models.
     *
     * @since 1.3.2
     *
     * @param string $modelId The model ID, with or without the `models/` prefix.
     * @return string The model ID to use in API requests (without the `models/` prefix).
     */
    public static function resolveModelId(string $modelId): string
    {
        $modelId = self::stripModelPrefix($modelId);
        return self::RETIRED_MODEL_REPLACEMENTS[$modelId] ?? $modelId;
    }

    /**
     * Removes a leading `models/` prefix from a model ID.
     *
     * @since 1.3.2
     *
     * @param string $modelId The model ID.
     * @return string The model ID without the prefix.
     */
    private static function stripModelPrefix(string $modelId): string
    {
        return str_starts_with($modelId, 'models/') ? substr($modelId, 7) : $modelId;
    }

    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function baseUrl(): string
    {
        return 'https://generativelanguage.googleapis.com/v1beta';
    }

    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function createModel(
        ModelMetadata $modelMetadata,
        ProviderMetadata $providerMetadata
    ): ModelInterface {
        // For multimodal text and image models, return the composition wrapper that implements both capabilities.
        $capabilitiesStringList = $modelMetadata->toArray()[ModelMetadata::KEY_SUPPORTED_CAPABILITIES];
        if (
            in_array('text_generation', $capabilitiesStringList, true) &&
            in_array('image_generation', $capabilitiesStringList, true)
        ) {
            return new GoogleTextAndImageGenerationModel($modelMetadata, $providerMetadata);
        }

        $capabilities = $modelMetadata->getSupportedCapabilities();
        foreach ($capabilities as $capability) {
            if ($capability->isTextToSpeechConversion()) {
                return new GoogleTextToSpeechConversionModel($modelMetadata, $providerMetadata);
            }
            if ($capability->isTextGeneration()) {
                return new GoogleTextGenerationModel($modelMetadata, $providerMetadata);
            }
            if ($capability->isImageGeneration()) {
                return new GoogleImageGenerationModel($modelMetadata, $providerMetadata);
            }
            // Embedding generation support was added in 1.4.0.
            if (
                $capability->isEmbeddingGeneration() &&
                interface_exists(EmbeddingGenerationModelInterface::class)
            ) {
                return new GoogleEmbeddingGenerationModel($modelMetadata, $providerMetadata);
            }
        }

        throw new RuntimeException(
            'Unsupported model capabilities: ' . implode(', ', $capabilities)
        );
    }

    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function createProviderMetadata(): ProviderMetadata
    {
        $providerMetadataArgs = [
            'google',
            'Google',
            ProviderTypeEnum::cloud(),
            'https://aistudio.google.com/app/api-keys',
            RequestAuthenticationMethod::apiKey()
        ];
        // Provider description support was added in the WordPress AI Client 1.2.0.
        if (version_compare(AiClient::VERSION, '1.2.0', '>=')) {
            // For WordPress, we should translate the description.
            if (function_exists('__')) {
                // phpcs:ignore Generic.Files.LineLength.TooLong
                $providerMetadataArgs[] = __('Text, image, speech and embedding generation with Gemini and Imagen.', 'ai-provider-for-google');
            } else {
                $providerMetadataArgs[] = 'Text, image, speech and embedding generation with Gemini and Imagen.';
            }
        }
        // Provider logoPath support was added in 1.3.0.
        if (version_compare(AiClient::VERSION, '1.3.0', '>=')) {
            $providerMetadataArgs[] = dirname(__DIR__, 2) . '/assets/images/google.svg';
        }
        return new ProviderMetadata(...$providerMetadataArgs);
    }

    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function createProviderAvailability(): ProviderAvailabilityInterface
    {
        // Check valid API access by attempting to list models.
        return new ListModelsApiBasedProviderAvailability(
            static::modelMetadataDirectory()
        );
    }

    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected static function createModelMetadataDirectory(): ModelMetadataDirectoryInterface
    {
        return new GoogleModelMetadataDirectory();
    }
}
