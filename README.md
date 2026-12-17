# Nano Banana 3 PHP Helper

A lightweight PHP helper for constructing and validating Text-to-Image and Image-to-Image request payloads for [Nano Banana 3](https://nanobanana3-ai.org/).

## Features

- Build structured payloads for text-to-image generation and photo editing
- Validate supported aspect ratios (`1:1`, `16:9`, `9:16`, `4:3`, `3:4`)
- Validate variation count (`1` to `4`) and supported source image formats (`jpeg`, `jpg`, `png`, `webp`)

## Installation

```bash
composer require andywang201212-design/nano-banana-3
```

## Usage

```php
<?php

use NanoBanana3\GenerationRequest;

$req = GenerationRequest::textToImage(
    'Night market with paper lanterns clustered on the right, wide frame for headline on the left',
    '16:9',
    2
);

$payload = $req->toArray();
```

## Links

- Official site: [Nano Banana 3](https://nanobanana3-ai.org/)
