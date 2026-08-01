<?php
namespace App\Enums;

enum TypeStatutEscale: string 
{
    case ANNONCE = 'ANNONCE';
    case CONFIRMEE = 'CONFIRMEE';
    case EN_COURS = 'EN_COURS';
    case CLOTUREE = 'CLOTUREE';

}