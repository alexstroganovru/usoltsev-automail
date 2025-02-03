<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @mixin IdeHelperProvider
 */
final class Provider extends Entity
{
    public const FIELD_RELATION_ID = 'provider_id';

    public const FIELD_EMAIL = 'email';

    public const FIELD_TARGET_EMAIL = 'target_email';

    protected $fillable = [self::FIELD_EMAIL, self::FIELD_TARGET_EMAIL, 'config'];

    protected $casts = ['config' => 'array'];

    public function emailList(): HasMany
    {
        return $this->hasMany(ProviderEmail::class, self::FIELD_RELATION_ID);
    }
}
