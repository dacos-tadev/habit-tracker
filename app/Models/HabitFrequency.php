<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Una fila del historial de frecuencias. `effective_from` se queda como 'Y-m-d', sin hora.
 *
 * @property string $effective_from
 * @property ?int $weekdays null es mensual.
 */
#[Fillable(['effective_from', 'weekdays'])]
class HabitFrequency extends Model
{
    public $timestamps = false;
}
