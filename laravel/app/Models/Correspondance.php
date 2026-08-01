<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory as FactoriesHasFactory;
use Illuminate\Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Correspondance extends Model
{
    use FactoriesHasFactory;
    protected $fillable = [
        'colonne_brute',
        'colonne_cible',
    ];

}
