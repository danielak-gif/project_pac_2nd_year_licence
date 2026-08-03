<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\TypeUser;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\TypeRole as TypeRole;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'emailpro',
        'login',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     *  @var list<string>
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

    /**
     * Relation N-N avec le modèle Role
     */
    public function roles() : BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    private function resolveRoleString(mixed $role): string
    {
        if ($role instanceof \BackedEnum) {
            return (string) $role->value;
        }

        if ($role instanceof \UnitEnum) {
                return $role->name;
            }

        if (is_object($role) && property_exists($role, 'value')) {
            return (string) $role->value;
        }

        return (string) $role;
    }

    /**
     * Verifier si l'utilisateur possède un rôle spécifique 
     */
    public function hasRole(mixed $role): bool
    {
        $targetRole = $this->resolveRoleString($role);
        $userRoleNames = array_map(
            [$this, 'resolveRoleString'],
            $this->roles->pluck('nom')->toArray()
        );

        return in_array($targetRole, $userRoleNames, true);
    }
    

    /**
     * Vérifier si l'utilisateur possède au moins un rôle parmi une liste
     */
    public function hasAnyRole(array $roles): bool
    {
        // extraire la valeur texte de chaque rôle fourni   
        $roleNames = array_map([$this, 'resolveRoleString'], $roles);

        // extraire les noms des rôles de l'utilisateur
        $userRoleNames = array_map(
            [$this, 'resolveRoleString'],
            $this->roles->pluck('nom')->toArray()
        ); 

        // comparons deux tableaux
        return count(array_intersect($userRoleNames, $roleNames)) > 0;  
    }
}
