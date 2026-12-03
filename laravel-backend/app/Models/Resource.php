<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resource extends Model
{
    use HasFactory;

    protected $fillable = [
        'resource_code',
        'name',
        'category',
        'file_type',
        'file_path',
        'file_size_bytes',
        'file_size_label',
        'uploaded_by_user_id',
        'uploaded_by_office',
        'downloads_count',
        'is_archived',
    ];

    protected function casts(): array
    {
        return [
            'is_archived' => 'boolean',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    public function engagementLogs(): HasMany
    {
        return $this->hasMany(EngagementLog::class);
    }

    public static function generateCode(): string
    {
        $next = (static::max('id') ?? 0) + 1;

        return sprintf('RES-%03d', $next);
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024) . ' KB';
        }

        return $bytes . ' B';
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->resource_code,
            'db_id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'type' => $this->file_type,
            'size' => $this->file_size_label,
            'sizeBytes' => (int) $this->file_size_bytes,
            'uploadedBy' => $this->uploaded_by_office,
            'uploadDate' => $this->created_at?->format('Y-m-d'),
            'downloads' => (int) $this->downloads_count,
            'isArchived' => (bool) $this->is_archived,
            'downloadUrl' => route('resources.download', $this->id),
        ];
    }
}
