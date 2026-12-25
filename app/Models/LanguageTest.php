<?php

namespace App\Models;

use App\Support\DateFormatter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LanguageTest extends Model
{
    use HasFactory;

    public const TYPES = ['TOEFL ITP', 'IELTS', 'TOAFL', 'UKBI'];

    public const TYPE_LABELS = [
        'TOEFL ITP' => 'TOEFL ITP®',
        'IELTS' => 'IELTS',
        'TOAFL' => 'TOAFL',
        'UKBI' => 'UKBI',
    ];

    public const STATUS_OPEN = 'Dibuka';

    public const STATUS_CLOSED = 'Ditutup';

    public const STATUSES = [self::STATUS_OPEN, self::STATUS_CLOSED];

    protected $fillable = [
        'name',
        'type',
        'test_date',
        'start_time',
        'end_time',
        'location',
        'fee',
        'quota',
        'registered_count',
        'registration_deadline',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'test_date' => 'date',
            'registration_deadline' => 'date',
            'fee' => 'integer',
            'quota' => 'integer',
            'registered_count' => 'integer',
        ];
    }

    protected function typeLabel(): Attribute
    {
        return Attribute::get(fn () => self::TYPE_LABELS[$this->type] ?? $this->type);
    }

    protected function sessionCode(): Attribute
    {
        return Attribute::get(function () {
            $abbreviations = ['TOEFL ITP' => 'ITP', 'IELTS' => 'IELTS', 'TOAFL' => 'TOAFL', 'UKBI' => 'UKBI'];
            $prefix = $abbreviations[$this->type] ?? strtoupper($this->type);
            preg_match('/Sesi\s+(\d+)/i', $this->name, $matches);

            return 'SESI-'.$prefix.'-'.($matches[1] ?? $this->id);
        });
    }

    protected function shortName(): Attribute
    {
        return Attribute::get(fn () => trim(preg_replace('/\s*Sesi\s+\d+/i', '', $this->name) ?? $this->name));
    }

    protected function formattedTestDate(): Attribute
    {
        return Attribute::get(fn () => DateFormatter::indonesianDate($this->test_date));
    }

    protected function formattedRegistrationDeadline(): Attribute
    {
        return Attribute::get(fn () => DateFormatter::indonesianDate($this->registration_deadline));
    }

    protected function startTimeLabel(): Attribute
    {
        return Attribute::get(fn () => $this->start_time.' WIB');
    }

    protected function timeRangeLabel(): Attribute
    {
        return Attribute::get(fn () => $this->end_time
            ? $this->start_time.' – '.$this->end_time.' WIB'
            : $this->start_time.' WIB');
    }

    protected function formattedFee(): Attribute
    {
        return Attribute::get(fn () => 'Rp '.number_format($this->fee, 0, ',', '.'));
    }

    protected function quotaSummary(): Attribute
    {
        return Attribute::get(fn () => $this->registered_count.' / '.$this->quota.' kursi');
    }

    protected function quotaLabel(): Attribute
    {
        return Attribute::get(fn () => 'Kuota: '.$this->quota_summary.($this->isFull() ? ' (Penuh)' : ''));
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function isFull(): bool
    {
        return $this->registered_count >= $this->quota;
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $type ? $query->where('type', $type) : $query;
    }

    public function scopeOfStatus(Builder $query, ?string $status): Builder
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('test_date')->orderBy('start_time')->orderBy('id');
    }
}
