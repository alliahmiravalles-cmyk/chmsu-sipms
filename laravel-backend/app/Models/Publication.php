<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publication extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'Draft';
    public const STATUS_PENDING = 'Pending Approval';
    public const STATUS_PUBLISHED = 'Published';
    public const STATUS_REJECTED = 'Rejected';
    public const STATUS_ARCHIVED = 'Archived';

    protected $fillable = [
        'pub_code',
        'title',
        'category',
        'author_id',
        'author_display',
        'summary',
        'content',
        'file_path',
        'status',
        'featured',
        'similarity_index',
        'dean_verified',
        'readership_score',
        'views_count',
        'downloads_count',
        'submitted_at',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'dean_verified' => 'boolean',
            'similarity_index' => 'float',
            'readership_score' => 'float',
            'submitted_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function approvalLogs(): HasMany
    {
        return $this->hasMany(ApprovalLog::class);
    }

    public function feedbackEntries(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function engagementLogs(): HasMany
    {
        return $this->hasMany(EngagementLog::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public static function generateCode(): string
    {
        $year = now()->format('Y');
        $next = (static::max('id') ?? 0) + 1;

        return sprintf('PUB-%s-%03d', $year, $next);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->pub_code,
            'db_id' => $this->id,
            'title' => $this->title,
            'category' => $this->category,
            'author' => $this->author_display,
            'author_id' => $this->author_id,
            'date' => ($this->published_at ?? $this->created_at)?->format('Y-m-d'),
            'status' => $this->status,
            'views' => (int) $this->views_count,
            'downloads' => (int) $this->downloads_count,
            'comments' => $this->feedback_entries_count ?? $this->feedbackEntries()->count(),
            'featured' => (bool) $this->featured,
            'similarityIndex' => $this->similarity_index,
            'deanVerified' => $this->dean_verified,
            'readershipScore' => $this->readership_score,
            'summary' => $this->summary,
            'fileUrl' => $this->file_path ? asset('storage/' . $this->file_path) : null,
        ];
    }
}
