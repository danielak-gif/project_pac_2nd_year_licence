<?php

namespace App\Enums;

enum TypeRole : string 
{
    case ADMINISTRATEUR = 'ADMINISTRATEUR';
    case AUDITEUR = 'AUDITEUR';
    case COMMANDANT_PORT = 'COMMANDANT_PORT';
    case DECIDEUR = 'DECIDEUR';
    case AGENT_MARITIME = 'AGENT_MARITIME';
    case DATA_ANALYST = 'DATA_ANALYST';
    
    case NULL = "";
}