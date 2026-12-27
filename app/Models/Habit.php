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

    public function markDone(string $date): void
    {
        $this->locked(fn () => $this->completions()->firstOrCreate(['date' => $date]));
    }

    public function markNotDone(string $date): void
    {
        $this->locked(fn () => $this->completions()->where('date', $date)->delete());
    }

    /**
     * Las escrituras de un hábito van en una transacción que bloquea su fila,
     * para que dos peticiones a la vez no se pisen.
     */
    private function locked(Closure $write): void
    {
        DB::transaction(function () use ($write) {
            $this->newQuery()->whereKey($this->id)->lockForUpdate()->first();
            $write();
        });
    }
}
