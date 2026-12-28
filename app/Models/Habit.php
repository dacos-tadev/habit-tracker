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
     * Solo se marcan y desmarcan los días de Timeline::markableDates(), y un hábito mensual admite
     * una marca por mes.
     *
     * @return ?string Por qué no se admite, o null si queda guardado.
     */
    public function markDone(string $date, string $today): ?string
    {
        return $this->writeIfMarkable($date, $today, function (Timeline $timeline) use ($date, $today) {
            [$from, $to] = $timeline->occasionOf($date);
            // Con un solo día no puede haber otra marca: se ahorra la consulta.
            $taken = $from === $to ? null
                : $this->completions()->whereBetween('date', [$from, $to])->where('date', '!=', $date)->first();
            if ($taken !== null) {
                $day = gmdate('j F', strtotime("$taken->date UTC"));

                // Solo se pide desmarcar lo que todavía se puede desmarcar.
                $undo = in_array($taken->date, $timeline->markableDates($today), true) ? ' Unmark that day first.' : '';

                return "This month is already done on $day.$undo";
            }
            $this->completions()->firstOrCreate(['date' => $date]);

            return null;
        });
    }

    /**
     * @return ?string Por qué no se admite, o null si queda guardado.
     */
    public function markNotDone(string $date, string $today): ?string
    {
        return $this->writeIfMarkable($date, $today, function () use ($date) {
            $this->completions()->where('date', $date)->delete();

            return null;
        });
    }

    /**
     * Guarda el nombre y la frecuencia a la vez: o los dos, o ninguno. Qué cambia y desde cuándo lo
     * decide Timeline. Sin frecuencia, solo cambia el nombre.
     *
     * Un cambio que reinicia las rachas necesita $confirmed.
     *
     * @return ?string Desde qué día valdría el cambio sin confirmar, o null si queda guardado.
     */
    public function edit(string $name, ?Frequency $frequency, string $today, bool $confirmed): ?string
    {
        return $this->locked(function () use ($name, $frequency, $today, $confirmed) {
            $change = $frequency === null ? null : $this->load('frequencies')->timeline()->change(
                $frequency,
                $today,
                $this->completions()->where('date', $today)->exists(),
            );
            if ($change !== null && $change['restarts'] && ! $confirmed) {
                return $change['from'];
            }

            $this->update(['name' => $name]);
            if ($change !== null) {
                $this->frequencies()->where('effective_from', '>=', $change['from'])->delete();
                if ($change['frequency'] !== null) {
                    $this->frequencies()->create(['effective_from' => $change['from'], 'weekdays' => $change['frequency']->bits()]);
                }
                $this->unsetRelation('frequencies');
            }

            return null;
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

    /**
     * @param  Closure(Timeline): ?string  $write
     */
    private function writeIfMarkable(string $date, string $today, Closure $write): ?string
    {
        return $this->locked(function () use ($date, $today, $write) {
            $timeline = $this->load('frequencies')->timeline();
            if (! in_array($date, $timeline->markableDates($today), true)) {
                return 'This day can no longer be marked. Reload the page.';
            }

            return $write($timeline);
        });
    }
}
