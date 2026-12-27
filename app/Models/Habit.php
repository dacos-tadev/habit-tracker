<?php

namespace App\Models;

use App\Domain\Frequency;
use App\Domain\Streaks;
use App\Domain\Timeline;
use Closure;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property string $name
 */
#[Fillable(['name'])]
class Habit extends Model
{
    /**
     * @return HasMany<HabitFrequency, $this>
     */
    public function frequencies(): HasMany
    {
        return $this->hasMany(HabitFrequency::class);
    }

    /**
     * @return HasMany<Completion, $this>
     */
    public function completions(): HasMany
    {
        return $this->hasMany(Completion::class);
    }

    public function timeline(): Timeline
    {
        return new Timeline($this->frequencies
            ->mapWithKeys(fn (HabitFrequency $row) => [$row->effective_from => new Frequency($row->weekdays)])
            ->all());
    }

    /**
     * @param  list<string>  $doneDates
     */
    public function streaks(array $doneDates, string $today): Streaks
    {
        return Streaks::of($this->timeline(), $doneDates, $today);
    }

    /**
     * Solo se marcan y desmarcan los días de Timeline::markableDates(). Devuelve false si el día
     * no se admite.
     */
    public function markDone(string $date, string $today): bool
    {
        return $this->writeIfMarkable($date, $today, fn () => $this->completions()->firstOrCreate(['date' => $date]));
    }

    public function markNotDone(string $date, string $today): bool
    {
        return $this->writeIfMarkable($date, $today, fn () => $this->completions()->where('date', $date)->delete());
    }

    /**
     * Comprobación y escritura van en una transacción que bloquea la fila del hábito: otra
     * petición no puede cambiar la frecuencia entre las dos.
     */
    private function writeIfMarkable(string $date, string $today, Closure $write): bool
    {
        return DB::transaction(function () use ($date, $today, $write) {
            $this->newQuery()->whereKey($this->id)->lockForUpdate()->first();

            if (! in_array($date, $this->load('frequencies')->timeline()->markableDates($today), true)) {
                return false;
            }
            $write();

            return true;
        });
    }
}
