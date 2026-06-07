<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Features\SupportTesting\Testable;

class TestingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (! $this->app->runningUnitTests()) {
            return;
        }

        Testable::macro('assertResource', function (string $property, $resource) {
            $expected = $resource->response()->getData(true);

            expect($this->$property)
                ->toEqual($expected['data'] ?? $expected);

            return $this;
        });

        Testable::macro('assertPaginatedResource', function (string $property, $resourceCollection) {
            $expected = $resourceCollection->response()->getData(true);

            expect($this->$property)
                ->toMatchArray([
                    'data' => $expected['data'],
                    'meta' => $expected['meta'] ?? [],
                    'links' => $expected['links'] ?? [],
                ]);

            return $this;
        });
    }
}