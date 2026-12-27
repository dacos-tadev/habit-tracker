<?php

namespace Database\Seeders;

use App\Domain\Frequency;
use App\Models\Completion;
use App\Models\User;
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

        $daily = Frequency::DAILY;
        $this->account('demo@example.com', $demoPassword, months: 6, habits: [
            // [nombre, días, porcentaje de cumplimiento, días seguidos hasta ayer]
            ['Read 20 pages', $daily, 85, 12],
            ['Morning walk', $daily, 75, 4],
            ['Gym', 1 | 4 | 16, 80, 0],
            ['Meditate', $daily, 60, 0],
            ['Plan the week', 64, 90, 0],
        ]);

        $this->account('perf@example.com', $perfPassword, months: 36, habits: array_map(
            fn (int $number) => [sprintf('Habit %02d', $number), $daily, 85, 0],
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
     * @param  list<array{string, int, int, int}>  $habits
     */
    private function account(string $email, string $password, int $months, array $habits): void
    {
        if (User::where('email', $email)->exists()) {
            $this->command->info("$email already exists: left as it is.");

            return;
        }

        DB::transaction(function () use ($email, $password, $months, $habits) {
            $user = User::forceCreate([
                'email' => $email,
                'password' => $password,
                'timezone' => 'Europe/Madrid',
                'email_verified_at' => now(),
            ]);
            $today = now($user->timezone)->startOfDay();
            $start = $today->copy()->subMonthsNoOverflow($months);
            $days = (int) $start->diffInDays($today);
            $completions = [];

            foreach ($habits as [$name, $weekdays, $rate, $run]) {
                $habit = $user->habits()->create(['name' => $name]);
                $habit->frequencies()->create(['effective_from' => $start->toDateString(), 'weekdays' => $weekdays]);
                $frequency = new Frequency($weekdays);

                // Hasta ayer: hoy queda por marcar.
                for ($ago = $days; $ago >= 1; $ago--) {
                    $day = $today->copy()->subDays($ago);
                    // Un reparto fijo, no aleatorio: los mismos datos cada vez.
                    if ($frequency->includes($day->isoWeekday()) && ($ago <= $run || crc32("$name $ago") % 100 < $rate)) {
                        $completions[] = ['habit_id' => $habit->id, 'date' => $day->toDateString()];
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
