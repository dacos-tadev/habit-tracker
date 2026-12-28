<?php

namespace App\Models;

use App\Domain\Frequency;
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
            ->mapWithKeys(fn (HabitFrequency $row) => [$row->effective_from => Frequency::fromBits($row->weekdays)])
            ->all());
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
     * Guarda el nombre y la frecuencia a la vez: o los dos, o ninguno. Qué cambia y desde cuándo lo
     * decide Timeline. Sin frecuencia, solo cambia el nombre.
     */
    public function edit(string $name, ?Frequency $frequency, string $today): void
    {
        $this->locked(function () use ($name, $frequency, $today) {
            $this->update(['name' => $name]);
            if ($frequency === null) {
                return;
            }

            $doneToday = $this->completions()->where('date', $today)->exists();
            $change = $this->load('frequencies')->timeline()->change($frequency, $today, $doneToday);
            if ($change === null) {
                return;
            }

            $this->frequencies()->where('effective_from', '>=', $change['from'])->delete();
            if ($change['frequency'] !== null) {
                $this->frequencies()->create(['effective_from' => $change['from'], 'weekdays' => $change['frequency']->bits()]);
            }
            $this->unsetRelation('frequencies');
        });
    }

    /**
     * Cada escritura va en una transacción que bloquea la fila del hábito: otra petición no puede
     * cambiar la frecuencia entre lo que se comprueba y lo que se guarda. Si entretanto lo han
     * borrado, responde 404.
     *
     * @template T
     *
     * @param  Closure(): T  $write
     * @return T
     */
    private function locked(Closure $write): mixed
    {
        return DB::transaction(function () use ($write) {
            $this->newQuery()->whereKey($this->id)->lockForUpdate()->firstOrFail();

            return $write();
        });
    }

    private function writeIfMarkable(string $date, string $today, Closure $write): bool
    {
        return $this->locked(function () use ($date, $today, $write) {
            if (! in_array($date, $this->load('frequencies')->timeline()->markableDates($today), true)) {
                return false;
            }
            $write();

            return true;
        });
    }
}
