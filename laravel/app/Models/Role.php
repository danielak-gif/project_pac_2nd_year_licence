<?php

namespace App\Models;

use App\Enums\TypeRole;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
        protected $fillable = [
        'nom',
    ];
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    protected function casts(): array
    {
        return [
            'nom' => TypeRole::class,
        ];
    }


}
 