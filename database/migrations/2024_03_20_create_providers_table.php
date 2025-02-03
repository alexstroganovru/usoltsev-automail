<?php

declare(strict_types=1);

use App\Models\Provider;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('providers', static function (Blueprint $table): void {
            $table->uuid();
            $table->string(Provider::FIELD_EMAIL)->unique();
            $table->string(Provider::FIELD_TARGET_EMAIL);
            $table->json('config');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('providers');
    }
};
