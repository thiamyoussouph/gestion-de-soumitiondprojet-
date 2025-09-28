<?php

namespace App\Enums;

enum StatutProjet: string
{
    case SOUMIS = 'Soumis';
    case VALIDE = 'Validé';
    case REJETE = 'Rejeté';
}