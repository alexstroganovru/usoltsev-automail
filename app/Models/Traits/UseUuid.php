<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Query\Builder;
use Str;

trait UseUuid
{
    use HasUuids;

    public const FIELD_ID = 'uuid';

    private string $regex = '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';

    public function getKeyName(): string
    {
        return self::FIELD_ID;
    }

    public function scopeUuid(
        $query,
        string $uuid,
        bool $first = true
    ): Model|Builder {
        (preg_match($this->regex, $uuid) !== 1) &&
        throw (new ModelNotFoundException)->setModel(static::class);

        $search = $query->where(self::FIELD_ID, $uuid);

        return $first ? $search->firstOrFail() : $search;
    }

    public function scopeIdOrUuId(
        $query,
        string $id_or_uuid,
        bool $first = true
    ): Model|Builder {
        ! is_string($id_or_uuid) && ! is_numeric($id_or_uuid) &&
        throw (new ModelNotFoundException)->setModel(static::class);

        preg_match($this->regex, $id_or_uuid) !== 1 &&
        throw (new ModelNotFoundException)->setModel(static::class);

        $search = $query->where(static fn ($query) => $query->where('id', $id_or_uuid)->orWhere(self::FIELD_ID, $id_or_uuid));

        return $first ? $search->firstOrFail() : $search;
    }

    public function initializeUuid(): void
    {
        $this->hidden[] = $this->getKeyName();
    }

    public static function generateUniqueUuid(): string
    {
        $uuid = Str::uuid()->toString();

        while (self::query()->whereKey($uuid)->exists()) {
            $uuid = Str::uuid()->toString();
        }

        return $uuid;
    }

    protected static function bootUuid(): void
    {
        static::saving(static function (self $model): void {
            $originalUuid = $model->getOriginal($model->getKeyName());
            if ($originalUuid !== $model->getKey()) {
                $model->{$model->getKeyName()} = $originalUuid;
            }
        });
    }
}
