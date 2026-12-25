<?php

namespace App\Models;

use App\Support\DateFormatter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    public const TYPE_BERITA = 'berita';

    public const TYPE_PENGUMUMAN = 'pengumuman';

    public const TYPES = [self::TYPE_BERITA, self::TYPE_PENGUMUMAN];

    public const TYPE_LABELS = [
        self::TYPE_BERITA => 'Berita Akademik',
        self::TYPE_PENGUMUMAN => 'Pengumuman Resmi',
    ];

    protected $fillable = [
        'type',
        'title',
        'slug',
        'content',
        'image',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function typeLabel(): Attribute
    {
        return Attribute::get(fn () => self::TYPE_LABELS[$this->type] ?? $this->type);
    }

    protected function formattedPublishedDate(): Attribute
    {
        return Attribute::get(fn () => DateFormatter::indonesianDate($this->published_at));
    }

    protected function excerpt(): Attribute
    {
        return Attribute::get(fn () => Str::limit(preg_replace('/\s+/', ' ', trim($this->content)) ?? '', 180));
    }

    public function paragraphs(): array
    {
        return array_values(array_filter(array_map(
            'trim',
            preg_split('/\R\R+/', trim($this->content)) ?: []
        )));
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $type ? $query->where('type', $type) : $query;
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }
}
