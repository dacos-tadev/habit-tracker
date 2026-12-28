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
     * Guarda el nombre y los días a la vez: o los dos, o ninguno.
     *
     * La frecuencia nueva vale desde hoy, o desde mañana si hoy está marcado, y el pasado no se
     * toca. Antes se borra lo que hubiera desde ese día y no se guarda una igual a la vigente: así,
     * deshacer un cambio el mismo día deja el historial como estaba. Sin frecuencia, solo cambia el
     * nombre.
     */
    public function edit(string $name, ?Frequency $frequency, string $today): void
    {
        $this->locked(function () use ($name, $frequency, $today) {
            $this->update(['name' => $name]);
            // El formulario reenvía los días guardados: cambiar solo el nombre no mueve un cambio
            // que empieza mañana.
            if ($frequency === null || $this->frequencies()->orderByDesc('effective_from')->first()?->weekdays === $frequency->bits()) {
                return;
            }
            $from = $this->completions()->where('date', $today)->exists()
                ? gmdate('Y-m-d', strtotime("$today UTC") + 86400)
                : $today;
            $this->frequencies()->where('effective_from', '>=', $from)->delete();

            if ($this->frequencies()->orderByDesc('effective_from')->first()?->weekdays !== $frequency->bits()) {
                $this->frequencies()->create(['effective_from' => $from, 'weekdays' => $frequency->bits()]);
            }
            $this->unsetRelation('frequencies');
        });
    }

    /**
     * Cada escritura va en una transacción que bloquea la fila del hábito: otra petición no puede
     * cambiar la frecuencia entre lo que se comprueba y lo que se guarda.
     *
     * @template T
     *
     * @param  Closure(): T  $write
     * @return T
     */
    private function locked(Closure $write): mixed
    {
        return DB::transaction(function () use ($write) {
            $this->newQuery()->whereKey($this->id)->lockForUpdate()->first();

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
