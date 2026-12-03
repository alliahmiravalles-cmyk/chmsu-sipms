<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedback';

    protected $fillable = [
        'feedback_code',
        'user_id',
        'publication_id',
        'sender_name',
        'sender_email',
        'context_title',
        'category',
        'message',
        'sentiment',
        'status',
        'editorial_response',
        'addressed_by',
        'addressed_at',
    ];

    protected function casts(): array
    {
        return [
            'addressed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'addressed_by');
    }

    public static function generateCode(): string
    {
        $next = (static::max('id') ?? 0) + 101;

        return sprintf('FB-%d', $next);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->feedback_code,
            'db_id' => $this->id,
            'sender' => $this->sender_name,
            'email' => $this->sender_email,
            'context' => $this->context_title,
            'category' => $this->category,
            'message' => $this->message,
            'sentiment' => $this->sentiment,
            'date' => $this->created_at?->format('Y-m-d'),
            'status' => $this->status,
            'response' => $this->editorial_response ?? '',
        ];
    }
}
