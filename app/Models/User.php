<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getAvatarUrlAttribute(): string
    {
        if (empty($this->avatar)) {
            return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&rounded=true&background=2271b1&color=ffffff&bold=true&size=128';
        }

        if (\Illuminate\Support\Str::startsWith($this->avatar, ['http://', 'https://'])) {
            return $this->avatar;
        }

        $cleanPath = ltrim($this->avatar, '/');
        if (\Illuminate\Support\Str::startsWith($cleanPath, 'storage/')) {
            return url($cleanPath);
        }

        return url('storage/' . $cleanPath);
    }

    public function adminlte_image(): string
    {
        return $this->avatar_url;
    }

    public function adminlte_desc(): string
    {
        return 'Customer';
    }

    public function adminlte_profile_url(): string
    {
        return 'customer.account.profile.edit';
    }
}
