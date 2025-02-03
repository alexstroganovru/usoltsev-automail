<?php

declare(strict_types=1);

namespace App\Models;

final class ProviderEmail extends Entity
{
    protected $fillable = ['uid', 'subject', 'sending_at'];

    protected function casts(): array
    {
        return ['sending_at' => 'datetime'];
    }
}
