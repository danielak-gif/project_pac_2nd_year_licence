<?php

namespace App\Enums;

enum TypeGraphique : string 
{
    case BARRES = 'BARRES';
    case COURBES = 'COURBES';
    case CAMEMBERT = 'CAMEMBERT';
    case CHIFFRE_CLE = 'CHIFFRE_CLE';
}