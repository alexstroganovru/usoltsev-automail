<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Provider extends Model
{
    public const FIELD_EMAIL = 'email';

    protected $fillable = [self::FIELD_EMAIL, 'target_email', 'config'];

    protected $casts = ['config' => 'array'];
}
