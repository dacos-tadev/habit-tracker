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

    /**
     * @return list<string>
     */
    public static function datesOf(int $habitId): array
    {
        return self::datesByHabit([$habitId])[$habitId] ?? [];
    }

    /**
     * Las fechas hechas de varios hábitos, agrupadas por hábito. Una sola consulta y sin un modelo
     * por marca: con años de historial, las colecciones de Laravel se notan.
     *
     * @param  list<int>  $habitIds
     * @return array<int, list<string>>
     */
    public static function datesByHabit(array $habitIds): array
    {
        $done = [];
        foreach (self::query()->whereIn('habit_id', $habitIds)->toBase()->get(['habit_id', 'date']) as $row) {
            $done[$row->habit_id][] = $row->date;
        }

        return $done;
    }
}
