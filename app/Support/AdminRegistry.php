<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class AdminRegistry
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function resources(): array
    {
        return config('admin.resources', []);
    }

    /**
     * @return array{slug: string, definition: array<string, mixed>, model: class-string}
     */
    public static function resolve(string $slug): array
    {
        $definitions = self::resources();

        if (! isset($definitions[$slug])) {
            throw new InvalidArgumentException("Unknown admin resource: {$slug}");
        }

        /** @var class-string<Model> $model */
        $model = $definitions[$slug]['model'];

        return [
            'slug' => $slug,
            'definition' => $definitions[$slug],
            'model' => $model,
        ];
    }
}
