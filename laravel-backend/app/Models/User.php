<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PERSONNEL = 'personnel';
    public const ROLE_CONTRIBUTOR = 'contributor';
    public const ROLE_STUDENT = 'student';

    public const ROLE_LABELS = [
        self::ROLE_ADMIN => 'Administrator',
        self::ROLE_PERSONNEL => 'Publication Personnel',
        self::ROLE_CONTRIBUTOR => 'Faculty/Staff Contributor',
        self::ROLE_STUDENT => 'Student/Information User',
    ];

    public const ROLE_BADGES = [
        self::ROLE_ADMIN => 'Administrator',
        self::ROLE_PERSONNEL => 'Editorial Staff',
        self::ROLE_CONTRIBUTOR => 'Faculty Author',
        self::ROLE_STUDENT => 'Student User',
    ];

    protected $fillable = [
        'user_code',
        'name',
        'short_name',
        'email',
        'password',
        'role',
        'department',
        'student_or_employee_id',
        'avatar_url',
        'status',
        'last_active_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_active_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class, 'author_id');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class, 'uploaded_by_user_id');
    }

    public function approvalLogs(): HasMany
    {
        return $this->hasMany(ApprovalLog::class, 'reviewer_id');
    }

    public function feedbackEntries(): HasMany
    {
        return $this->hasMany(Feedback::class, 'user_id');
    }

    public function hasRole(string|array $roles): bool
    {
        $allowed = is_array($roles) ? $roles : [$roles];

        return in_array($this->role, $allowed, true);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_LABELS[$this->role] ?? ucfirst($this->role);
    }

    public function getBadgeAttribute(): string
    {
        return self::ROLE_BADGES[$this->role] ?? ucfirst($this->role);
    }

    public function getDisplayShortNameAttribute(): string
    {
        return $this->short_name ?: $this->name;
    }

    public static function mapLabelToRole(string $input): string
    {
        $normalized = strtolower(trim($input));

        return match ($normalized) {
            'admin', 'administrator' => self::ROLE_ADMIN,
            'personnel', 'publication personnel', 'editorial staff' => self::ROLE_PERSONNEL,
            'contributor', 'faculty contributor', 'faculty/staff contributor' => self::ROLE_CONTRIBUTOR,
            default => self::ROLE_STUDENT,
        };
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->user_code ?? ('USR-' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT)),
            'db_id' => $this->id,
            'name' => $this->name,
            'shortName' => $this->display_short_name,
            'email' => $this->email,
            'roleKey' => $this->role,
            'role' => $this->role_label,
            'badge' => $this->badge,
            'department' => $this->department ?? 'Unassigned',
            'status' => $this->status,
            'avatar' => $this->avatar_url ?? '',
            'lastActive' => $this->last_active_at
                ? $this->last_active_at->diffForHumans()
                : 'Never',
            'publicationsCount' => $this->publications_count ?? $this->publications()->count(),
        ];
    }
}
