<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'token', 'remember_me', 'expires_at', 'last_used_at'])]
#[Hidden(['token'])]
class ApiToken extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'remember_me' => 'boolean',
            'expires_at' => 'datetime',
            'last_used_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Membuat token API baru untuk user dan mengembalikan kunci teks aslinya.
     */
    public static function issueFor(User $user, bool $rememberMe = false): string
    {
        $plainTextToken = Str::random(64);
        $expiresAt = $rememberMe
            ? now()->addDays((int) config('cmetric.remember_token_ttl_days', 7))
            : now()->addHours((int) config('cmetric.token_ttl_hours', 24));

        self::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $plainTextToken),
            'remember_me' => $rememberMe,
            'expires_at' => $expiresAt,
        ]);

        return $plainTextToken;
    }

    /**
     * Mencari data token yang masih aktif (belum kedaluwarsa) berdasarkan kunci teks aslinya.
     */
    public static function findValidToken(string $plainTextToken): ?self
    {
        return self::query()
            ->with('user.company')
            ->where('token', hash('sha256', $plainTextToken))
            ->where('expires_at', '>', now())
            ->first();
    }
}
