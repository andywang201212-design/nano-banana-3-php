<?php

declare(strict_types=1);

namespace NanoBanana3;

use InvalidArgumentException;

final class GenerationRequest
{
    public const SUPPORTED_ASPECT_RATIOS = ['1:1', '16:9', '9:16', '4:3', '3:4'];
    public const SUPPORTED_FORMATS = ['jpeg', 'jpg', 'png', 'webp'];

    private string $mode;
    private string $prompt;
    private string $aspectRatio;
    private int $variations;
    private ?string $sourceImage;

    private function __construct(
        string $mode,
        string $prompt,
        string $aspectRatio,
        int $variations,
        ?string $sourceImage
    ) {
        $prompt = trim($prompt);
        if ($prompt === '') {
            throw new InvalidArgumentException('Prompt must not be empty.');
        }
        if (!in_array($aspectRatio, self::SUPPORTED_ASPECT_RATIOS, true)) {
            throw new InvalidArgumentException('Unsupported aspect ratio: ' . $aspectRatio);
        }
        if ($variations < 1 || $variations > 4) {
            throw new InvalidArgumentException('Variations must be between 1 and 4.');
        }
        $this->mode = $mode;
        $this->prompt = $prompt;
        $this->aspectRatio = $aspectRatio;
        $this->variations = $variations;
        $this->sourceImage = $sourceImage;
    }

    public static function textToImage(string $prompt, string $aspectRatio = '1:1', int $variations = 1): self
  {
        return new self('text-to-image', $prompt, $aspectRatio, $variations, null);
  }

    public static function imageToImage(string $sourceImage, string $prompt, string $aspectRatio = '1:1', int $variations = 1): self
  {
        $ext = strtolower(pathinfo($sourceImage, PATHINFO_EXTENSION));
        if ($ext !== '' && !in_array($ext, self::SUPPORTED_FORMATS, true)) {
            throw new InvalidArgumentException('Unsupported source image format: ' . $ext);
        }
        return new self('image-to-image', $prompt, $aspectRatio, $variations, $sourceImage);
  }

    public function toArray(): array
  {
        $data = [
            'mode' => $this->mode,
            'prompt' => $this->prompt,
            'aspect_ratio' => $this->aspectRatio,
            'variations' => $this->variations,
            'homepage' => 'https://nanobanana3-ai.org/',
        ];
        if ($this->sourceImage !== null) {
            $data['source_image'] = $this->sourceImage;
        }
        return $data;
  }
}































































