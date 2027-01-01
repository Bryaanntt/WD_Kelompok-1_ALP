<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

// Model untuk tabel api_tokens (penyimpanan auth_key setelah login lewat API)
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

    // Relasi ke pemilik akun di tabel users
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Buat token acak baru, simpan versi hash ke database, lalu kembalikan token aslinya ke user
    public static function createForUser(User $user, bool $rememberMe = false): string
    {
        $plainToken = Str::random(64);
        $expiresAt = $rememberMe
            ? now()->addDays((int) config('cmetric.remember_token_ttl_days', 7))
            : now()->addHours((int) config('cmetric.token_ttl_hours', 24));

        self::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $plainToken),
            'remember_me' => $rememberMe,
            'expires_at' => $expiresAt,
        ]);

        return $plainToken;
    }

    // Cari token yang cocok di tabel api_tokens dan pastikan masa aktifnya belum habis
    public static function findActiveToken(string $plainToken): ?self
    {
        return self::query()
            ->with('user.company')
            ->where('token', hash('sha256', $plainToken))
            ->where('expires_at', '>', now())
            ->first();
    }
}
