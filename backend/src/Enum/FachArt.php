<?php

namespace App\Enum;

/**
 * Wertebereich für FACH.art laut ER-Modell: "Theorie/Labor".
 * Kein Entity, sondern ein Backed Enum, das Doctrine über `enumType` als String speichert.
 */
enum FachArt: string
{
    case THEORIE = 'Theorie';
    case LABOR = 'Labor';
    case THEORIE_LABOR = 'Theorie/Labor';
}
