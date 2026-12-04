<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_BENDAHARA = 'bendahara';
    public const ROLE_KETUA_RT = 'ketua_rt';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN => 'Super Admin',
        self::ROLE_ADMIN => 'Admin / Pengurus',
        self::ROLE_BENDAHARA => 'Bendahara',
        self::ROLE_KETUA_RT => 'Ketua RT',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function tokens(): MorphMany
    {
        return $this->morphMany(PersonalAccessToken::class, 'tokenable');
    }

    /**
     * Issue a Sanctum-compatible personal access token with role abilities.
     *
     * @return array{accessToken: PersonalAccessToken, plainTextToken: string}
     */
    public function createToken(string $name, ?array $abilities = null, ?\DateTimeInterface $expiresAt = null): array
    {
        $plain = Str::random(48);
        $abilities ??= $this->defaultAbilities();
        $expiresAt ??= now()->addDays(7);

        $token = $this->tokens()->create([
            'name' => $name,
            'token' => hash('sha256', $plain),
            'abilities' => $abilities,
            'expires_at' => $expiresAt,
        ]);

        return [
            'accessToken' => $token,
            'plainTextToken' => $token->id.'|'.$plain,
        ];
    }

    public function defaultAbilities(): array
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => ['*'],
            self::ROLE_ADMIN => ['cms:manage', 'documents:manage', 'reports:view'],
            self::ROLE_BENDAHARA => ['cash:manage', 'households:manage', 'reports:view', 'documents:manage'],
            self::ROLE_KETUA_RT => ['cash:approve', 'cash:lock', 'households:view', 'reports:view', 'cms:manage', 'documents:manage'],
            default => [],
        };
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isPengurus(): bool
    {
        return $this->hasRole(self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN, self::ROLE_BENDAHARA, self::ROLE_KETUA_RT);
    }

    public function canManageCms(): bool
    {
        return $this->hasRole(self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN, self::ROLE_KETUA_RT);
    }

    public function canManageCash(): bool
    {
        return $this->hasRole(self::ROLE_SUPER_ADMIN, self::ROLE_BENDAHARA);
    }

    public function canViewHouseholds(): bool
    {
        return $this->hasRole(self::ROLE_SUPER_ADMIN, self::ROLE_BENDAHARA, self::ROLE_KETUA_RT);
    }

    public function canApproveCash(): bool
    {
        return $this->hasRole(self::ROLE_SUPER_ADMIN, self::ROLE_KETUA_RT);
    }

    public function canLockPeriod(): bool
    {
        return $this->hasRole(self::ROLE_SUPER_ADMIN, self::ROLE_BENDAHARA, self::ROLE_KETUA_RT);
    }

    public function canManageDocuments(): bool
    {
        return $this->isPengurus();
    }
}
