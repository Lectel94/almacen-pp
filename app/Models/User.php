<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable
{
    use HasRoles;
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /* use Auditable;

    protected $auditExclude = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
        'email_verified_at'
    ]; */

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
            'name',
            'email',
            'password',
            'business_name',
            'address',
            'phone',
            'city',
            'state',
            'zip_code',
            'business_type',
            'tax_id_no',
            'receiving_hours',
            'chain_stores',
            'zone',
        ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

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

     public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function cartItems()
    {
        return $this->hasMany(TempCart::class);
    }

        /**
     * Roles considerados como "clientes" asignables a un vendedor
     */
    public const CLIENT_ROLES = ['Category1', 'Category2', 'Category3', 'Category4'];

    /**
     * Vendedor al que está asignado este usuario (si aplica)
     */
    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendedor_id');
    }

    /**
     * Clientes asignados a este vendedor
     */
    public function clientes(): HasMany
    {
        return $this->hasMany(User::class, 'vendedor_id');
    }

    public function isVendedor(): bool
    {
        return $this->hasRole('Vendedor');
    }

    /**
     * ¿El usuario es un "cliente" (Category1-4)?
     */
    public function isCliente(): bool
    {
        return $this->hasAnyRole(self::CLIENT_ROLES);
    }

    /**
     * Devuelve los clientes (Category1-4) que el usuario autenticado puede ver.
     * - Vendedor (no Admin, no Almacen): solo los asignados a él.
     * - Admin / Almacen: todos los clientes.
     */
    public static function clientsForUser(User $authUser)
    {
        $isRestrictedVendedor = $authUser->hasRole('Vendedor')
            && !$authUser->hasRole('Admin')
            && !$authUser->hasRole('Almacen');

        $query = User::whereHas('roles', fn ($q) => $q->whereIn('name', self::CLIENT_ROLES));

        if ($isRestrictedVendedor) {
            $query->where('vendedor_id', $authUser->id);
        }

        return $query->orderBy('name')->get();
    }

    /**
     * ¿El usuario autenticado es un Vendedor restringido (no Admin/Almacen)?
     */
    public function isRestrictedVendedor(): bool
    {
        return $this->hasRole('Vendedor')
            && !$this->hasRole('Admin')
            && !$this->hasRole('Almacen');
    }
}


