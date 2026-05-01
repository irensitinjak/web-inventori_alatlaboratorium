<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model User
 * 
 * Properti ini membantu editor seperti VSCode agar tidak memunculkan warning:
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string|null $role
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Field yang boleh diisi mass assignment
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // pastikan role ada di tabel jika digunakan
    ];

    /**
     * Field yang tidak akan ditampilkan ketika User dijadikan array/json
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting kolom (tipe data) otomatis
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // otomatis bcrypt password
    ];

    /**
     * Relasi: 1 User bisa memiliki banyak Item
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'user_id');
    }
}