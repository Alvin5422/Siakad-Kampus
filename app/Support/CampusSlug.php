<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CampusSlug
{
    public static function unique(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        $slug = $base !== '' ? $base : 'konten';
        $candidate = $slug;
        $suffix = 2;

        while (self::exists($modelClass, $candidate, $ignoreId)) {
            $candidate = "{$slug}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    protected static function exists(string $modelClass, string $slug, ?int $ignoreId = null): bool
    {
        /** @var Model $modelClass */
        $query = $modelClass::query();

        if (in_array(SoftDeletes::class, class_uses_recursive($modelClass), true)) {
            $query->withTrashed();
        }

        if ($ignoreId) {
            $query->whereKeyNot($ignoreId);
        }

        return $query->where('slug', $slug)->exists();
    }
}
