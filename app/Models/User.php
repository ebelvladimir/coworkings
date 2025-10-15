<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @method static whereHas(string $string, \Closure $param)
 * @method static where(string $string, mixed $input)
 * @method static find(mixed $input)
 * @method static firstOrCreate(string[] $array)
 * @property mixed $id
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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

    // Методы для аутентификации

    public function getUserRoles()
    {
        return $this->roles()
            ->select('roles.*', 'role_user.partner_id', 'role_user.coworking_id')
            ->get();
    }

    /**
     * Получить конкретную роль
     */
    public function getRole(string $roleKey)
    {
        return $this->roles()
            ->where('key', $roleKey)
            ->select('roles.*', 'role_user.partner_id', 'role_user.coworking_id')
            ->first();
    }

    /**
     * Получить partner_id для роли
     */
    public function getPartnerIdForRole(string $roleKey)
    {
        $role = $this->getRole($roleKey);
        return $role ? $role->pivot->partner_id : null;
    }

    /**
     * Получить все partner_id пользователя
     */
    public function getAllPartnerIds(): array
    {
        return $this->roles()
            ->wherePivotNotNull('partner_id')  // Фильтр по pivot-полю
            ->pluck('partner_id')              // Получаем только partner_id
            ->unique()                         // Убираем дубликаты
            ->values()                         // Сбрасываем ключи
            ->toArray();                       // Преобразуем в массив
    }

    

    /**
     * Получить coworking_id для роли
     */
    public function getCoworkingIdForRole(string $roleKey)
    {
        $role = $this->getRole($roleKey);
        return $role ? $role->pivot->coworking_id : null;
    }

    /**
     * Получить все coworking_id пользователя
     */
    public function getAllCoworkingIds()
    {
        return $this->roles()
            ->whereNotNull('coworking_id')
            ->pluck('coworking_id')
            ->unique()
            ->toArray();
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class)->withPivot('partner_id', 'coworking_id');
    }

    private function getRoleId(string $key)
    {
        return (Role::where('key', $key)->select(['id', 'key'])->first())->id;
    }

    public function hasRole($role)
    {
        return $this->roles()->where('role_id', $this->getRoleId($role))->whereNull('partner_id')->whereNull('coworking_id')->exists();
    }

    public function hasRoleForPartner($role, $partner_id)
    {
        return $this->roles()->where('role_id', $this->getRoleId($role))->where('partner_id', $partner_id)->whereNull('coworking_id')->exists();
    }
    public function hasRoleForCoworking($role, $coworking_id)
    {
        return $this->roles()->where('role_id', $this->getRoleId($role))->where('coworking_id', $coworking_id)->exists();
    }
}
