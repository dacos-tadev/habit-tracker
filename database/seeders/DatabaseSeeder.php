<?php

namespace Database\Seeders;

use App\Domain\Frequency;
use App\Models\Completion;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * La cuenta de demostración y la de medida del rendimiento. Solo en local; una cuenta que ya
 * existe no se toca.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            throw new RuntimeException('The demo data is only for the local environment.');
        }

        // Las dos se comprueban antes de crear nada.
        $demoPassword = $this->password('demo.password', 'DEMO_PASSWORD');
        $perfPassword = $this->password('demo.perf_password', 'PERF_PASSWORD');

        $daily = Frequency::EVERY_DAY;
        $this->account('demo@example.com', $demoPassword, months: 6, habits: [
            // [nombre, días (null es mensual), porcentaje de cumplimiento, días seguidos hasta ayer]
            ['Read 20 pages', $daily, 85, 12],
            ['Morning walk', $daily, 75, 4],
            ['Gym', [1, 3, 5], 80, 0],
            ['Meditate', $daily, 60, 0],
            ['Plan the week', [7], 90, 0],
            ['Review the budget', null, 90, 0],
            ['Call the family', null, 80, 0],
        ]);

        // El caso que se mide: 20 hábitos, 5 de ellos mensuales, con 10 cambios de frecuencia cada uno.
        $this->account('perf@example.com', $perfPassword, months: 36, changes: 10, habits: array_map(
            fn (int $number) => [sprintf('Habit %02d', $number), $number <= 15 ? $daily : null, 85, 0],
            range(1, 20),
        ));
    }

    private function password(string $key, string $variable): string
    {
        $password = config($key);
        if (! is_string($password) || $password === '') {
            throw new RuntimeException("Set $variable in .env before seeding.");
        }

        return $password;
    }

    /**
     * @param  list<array{string, ?list<int>, int, int}>  $habits
     * @param  int  $changes  Cambios de frecuencia de cada hábito, uno cada tres meses: va y vuelve.
     */
    private function account(string $email, string $password, int $months, array $habits, int $changes = 0): void
    {
        if (User::where('email', $email)->exists()) {
            $this->command->info("$email already exists: left as it is.");

            return;
        }

        DB::transaction(function () use ($email, $password, $months, $habits, $changes) {
            $user = User::forceCreate([
                'email' => $email,
                'password' => $password,
                'timezone' => 'Europe/Madrid',
                'email_verified_at' => now(),
            ]);
            $today = CarbonImmutable::parse($user->today(), 'UTC');
            $first = $today->subMonthsNoOverflow($months);
            $start = $first->toDateString();
            $yesterday = $today->subDay()->toDateString();
            $completions = [];

            foreach ($habits as [$name, $days, $rate, $run]) {
                $base = new Frequency($days);
                // Un semanal alterna con los días laborables, y un mensual, con todos los días.
                $other = new Frequency($days === null ? Frequency::EVERY_DAY : [1, 2, 3, 4, 5]);
                $habit = $user->addHabit($name, $base, $start);
                for ($change = 1; $change <= $changes; $change++) {
                    $habit->frequencies()->create([
                        'effective_from' => $first->addMonthsNoOverflow(3 * $change)->toDateString(),
                        'weekdays' => ($change % 2 === 1 ? $other : $base)->bits(),
                    ]);
                }

                // Hasta ayer: hoy queda por marcar.
                $timeline = $habit->timeline();
                foreach ($timeline->dueDates($yesterday) as $date) {
                    $ago = (int) CarbonImmutable::parse($date, 'UTC')->diffInDays($today);
                    // Un reparto fijo, no aleatorio: los mismos datos cada vez.
                    $done = $timeline->frequencyOn($date)?->isMonthly()
                        // Una marca al mes como mucho: cada hábito, su día.
                        ? (int) substr($date, 8) === 1 + crc32($name) % 28 && crc32("$name $ago") % 100 < $rate
                        : $ago <= $run || crc32("$name $ago") % 100 < $rate;
                    if ($done) {
                        $completions[] = ['habit_id' => $habit->id, 'date' => $date];
                    }
                }
            }

            foreach (array_chunk($completions, 1000) as $chunk) {
                Completion::insert($chunk);
            }
        });

        $this->command->info("$email created.");
    }
}
