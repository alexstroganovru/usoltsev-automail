<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Provider;
use Illuminate\Database\Seeder;
use Throwable;

class AddDefaultProvidersSeeder extends Seeder
{
    public function run(): void
    {
        try {
            $providers = $this->getData();
        } catch (Throwable $e) {
            report($e);
            $this->command->warn('File providers.json - not found');
            return;
        }

        collect($providers)->each(fn (array $providerData) => $this->createProvider($providerData));
    }

    private function getData(): array
    {
        return json_decode(file_get_contents(__DIR__.'/data/providers.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    // ---

    private function createProvider(array $providerData): Provider
    {
        return Provider::query()->create($providerData);
    }
}
