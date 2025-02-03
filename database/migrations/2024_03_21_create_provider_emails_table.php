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
        Schema::create('provider_emails', static function (Blueprint $table): void {
            $table->uuid();
            /*
            $table->foreignIdFor(Provider::class, Provider::FIELD_RELATION_ID)
                ->constrained('providers', Provider::FIELD_ID)
                ->cascadeOnDelete();
            */
            $table->uuid(Provider::FIELD_RELATION_ID);
            $table->integer('uid');
            $table->string('subject')->nullable();
            $table->dateTime('sending_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_emails');
    }
};
