<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Un hábito hecho en una fecha. `date` se queda como 'Y-m-d', sin hora.
 *
 * @property int $habit_id
 * @property string $date
 */
#[Fillable(['date'])]
class Completion extends Model
{
    public $timestamps = false;
}
