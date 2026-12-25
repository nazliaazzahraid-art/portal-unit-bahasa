<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'content',
    ];

    public static function value(string $key, string $default = ''): string
    {
        return static::query()->where('key', $key)->value('content') ?? $default;
    }

    public static function valuesFor(array $keys): array
    {
        return static::query()->whereIn('key', $keys)->pluck('content', 'key')->all();
    }
}
