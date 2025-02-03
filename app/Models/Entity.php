<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\UseUuid;
use Illuminate\Database\Eloquent\Model;

abstract class Entity extends Model
{
    use UseUuid;

    public const FIELD_ID = 'uuid';
}
