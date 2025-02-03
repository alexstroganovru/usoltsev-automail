<?php

declare(strict_types=1);

namespace App\DTO;

use App\Models\Provider;

final readonly class ProviderData
{
    public function __construct(
        public string $email,
        public string $targetEmail,
        public SpreadsheetConfig $config,
    ) {}

    public static function fromModel(Provider $provider): self
    {
        return new self(
            email: $provider->email,
            targetEmail: $provider->target_email,
            config: SpreadsheetConfig::from($provider->config)
        );
    }
}
